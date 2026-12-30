<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\CardTransaction;
use App\Models\CardType;
use App\Models\Settings;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CardController extends Controller
{
    // ──────────────────────────────────────
    //  INDEX — list user's cards
    // ──────────────────────────────────────

    public function index()
    {
        $settings = Settings::find(1);
        $title    = 'My Cards';
        $cards    = Card::with('cardType')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.cards.index', compact('settings', 'title', 'cards'));
    }

    // ──────────────────────────────────────
    //  CREATE — show apply form
    // ──────────────────────────────────────

    public function create()
    {
        $settings  = Settings::find(1);
        $title     = 'Apply for a Card';
        $cardTypes = CardType::active()->latest()->get();

        return view('user.cards.apply', compact('settings', 'title', 'cardTypes'));
    }

    // ──────────────────────────────────────
    //  STORE — submit application
    // ──────────────────────────────────────

    public function store(Request $request)
    {
        $validated = $request->validate([
            'card_type_id'               => 'required|exists:card_types,id',
            'card_holder'                => 'required|string|max:100',
            'shipping_address.line1'     => 'required_if:card_type,physical|nullable|string|max:255',
            'shipping_address.city'      => 'required_if:card_type,physical|nullable|string|max:100',
            'shipping_address.country'   => 'required_if:card_type,physical|nullable|string|max:100',
            'shipping_address.postcode'  => 'required_if:card_type,physical|nullable|string|max:20',
        ]);

        $cardType = CardType::findOrFail($validated['card_type_id']);

        if (!$cardType->is_active) {
            return back()->with('error', 'This card type is no longer available.');
        }

        /** @var User $user */
        $user = Auth::user();

        // Check if user already has a pending/active card of the same type
        $existing = Card::where('user_id', $user->id)
            ->where('card_type_id', $cardType->id)
            ->whereIn('status', ['pending', 'active'])
            ->first();

        if ($existing) {
            return back()->with('error', 'You already have a pending or active card of this type.');
        }

        // Fee check (fee is deducted on admin approval, not here)
        if ($cardType->fee > 0 && $user->available_bal < $cardType->fee) {
            return back()->with('error', "Insufficient balance. A fee of {$settings->currency}{$cardType->fee} is required.");
        }

        DB::transaction(function () use ($user, $cardType, $validated, $request) {
            $shippingAddress = null;
            if ($cardType->type === 'physical') {
                $shippingAddress = $request->input('shipping_address');
            }

            Card::create([
                'user_id'          => $user->id,
                'card_type_id'     => $cardType->id,
                'card_holder'      => $validated['card_holder'],
                'status'           => 'pending',
                'shipping_address' => $shippingAddress,
            ]);
        });

        // Notify the user their application was received
        try {
            NotificationService::notifyUser(
                $user,
                'card',
                'Card Application Submitted',
                "Your application for a {$cardType->name} has been submitted and is pending review.",
                route('cards.index')
            );
        } catch (\Exception $e) {
            Log::warning('Card application notification failed: ' . $e->getMessage());
        }

        return redirect()->route('cards.index')->with('success', 'Card application submitted. Pending review.');
    }

    // ──────────────────────────────────────
    //  SHOW — single card detail
    // ──────────────────────────────────────

    public function show(Card $card)
    {
        $this->authorizeCard($card);

        $settings = Settings::find(1);
        $title    = 'Card Details';
        $card->load(['cardType', 'transactions' => fn($q) => $q->latest()->limit(50)]);

        return view('user.cards.show', compact('settings', 'title', 'card'));
    }

    // ──────────────────────────────────────
    //  REVEAL — return full card number + CVV
    // ──────────────────────────────────────

    public function reveal(Card $card)
    {
        $this->authorizeCard($card);

        return response()->json([
            'card_number' => $card->card_number,
            'cvv'         => $card->cvv,
        ]);
    }

    // ──────────────────────────────────────
    //  FUND — top-up card from account balance
    // ──────────────────────────────────────

    public function fund(Request $request, Card $card)
    {
        $this->authorizeCard($card);

        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        if ($card->status !==  (int) 'active') {
            return back()->with('error', 'Only active cards can be funded.');
        }

        /** @var User $user */
        $user = Auth::user();

        if ($user->available_bal < $request->amount) {
            return back()->with('error', 'Insufficient account balance.');
        }

        DB::transaction(function () use ($request, $card, $user) {
            $user->decrement('account_bal', $request->amount);
            $card->increment('balance', $request->amount);

            CardTransaction::create([
                'card_id'     => $card->id,
                'user_id'     => $user->id,
                'type'        => 'fund',
                'amount'      => $request->amount,
                'description' => 'Card top-up from account balance',
                'status'      => 'completed',
                'reference'   => 'FUND-' . strtoupper(Str::random(12)),
            ]);
        });

        return back()->with('success', 'Card funded successfully.');
    }

    // ──────────────────────────────────────
    //  WITHDRAW — return card balance to account
    // ──────────────────────────────────────

    public function withdraw(Request $request, Card $card)
    {
        $this->authorizeCard($card);

        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        if ($card->status !==  (int) 'active') {
            return back()->with('error', 'Only active cards allow withdrawal.');
        }

        if ($card->balance < $request->amount) {
            return back()->with('error', 'Withdrawal amount exceeds card balance.');
        }

        DB::transaction(function () use ($request, $card) {
            $user = User::lockForUpdate()->find($card->user_id);
            $card->decrement('balance', $request->amount);
            $user->increment('account_bal', $request->amount);

            CardTransaction::create([
                'card_id'     => $card->id,
                'user_id'     => $user->id,
                'type'        => 'withdraw',
                'amount'      => $request->amount,
                'description' => 'Withdrawal to account balance',
                'status'      => 'completed',
                'reference'   => 'WIT-' . strtoupper(Str::random(12)),
            ]);
        });

        return back()->with('success', 'Funds withdrawn to your account balance.');
    }

    // ──────────────────────────────────────
    //  FREEZE / UNFREEZE
    // ──────────────────────────────────────

    public function freeze(Card $card)
    {
        $this->authorizeCard($card);

        if ($card->status !==  (int) 'active') {
            return back()->with('error', 'Only active cards can be frozen.');
        }

        $card->update(['status' => 'frozen']);

        return back()->with('success', 'Card frozen. No transactions will be processed.');
    }

    public function unfreeze(Card $card)
    {
        $this->authorizeCard($card);

        if ($card->status !==  (int) 'frozen') {
            return back()->with('error', 'Card is not currently frozen.');
        }

        $card->update(['status' => 'active']);

        return back()->with('success', 'Card unfrozen and is now active.');
    }

    // ──────────────────────────────────────
    //  HELPER
    // ──────────────────────────────────────

    protected function authorizeCard(Card $card): void
    {
        if ($card->user_id !==  (int) Auth::id()) {
            abort(403, 'Unauthorized.');
        }
    }
}
