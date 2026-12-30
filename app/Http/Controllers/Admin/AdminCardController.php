<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\CardTransaction;
use App\Models\CardType;
use App\Models\Settings;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AdminCardController extends Controller
{
    // ──────────────────────────────────────
    //  INDEX — tabbed overview
    // ──────────────────────────────────────

    public function index(Request $request)
    {
        $settings = Settings::find(1);
        $title    = 'Digital Cards';
        $tab      = $request->get('tab', 'types');

        $cardTypes = CardType::withCount('cards')->latest()->get();

        $cardsQuery = Card::with(['user', 'cardType']);

        switch ($tab) {
            case 'pending':
                $cardsQuery->where('status', 'pending');
                break;
            case 'active':
                $cardsQuery->where('status', 'active');
                break;
            case 'frozen':
                $cardsQuery->where('status', 'frozen');
                break;
            case 'rejected':
                $cardsQuery->where('status', 'rejected');
                break;
            case 'applications':
                $cardsQuery->whereIn('status', ['pending', 'rejected']);
                break;
        }

        $cards = $cardsQuery->latest()->get();

        $stats = [
            'pending'     => Card::where('status', 'pending')->count(),
            'active'      => Card::where('status', 'active')->count(),
            'frozen'      => Card::where('status', 'frozen')->count(),
            'total_types' => CardType::count(),
        ];

        return view('admin.cards.index', compact('settings', 'title', 'tab', 'cardTypes', 'cards', 'stats'));
    }

    // ──────────────────────────────────────
    //  CARD TYPE CRUD
    // ──────────────────────────────────────

    public function createType()
    {
        $settings = Settings::find(1);
        $title    = 'Create Card Type';
        $cardType = null;
        return view('admin.cards.type_form', compact('settings', 'title', 'cardType'));
    }

    public function storeType(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'type'          => 'required|in:virtual,physical',
            'network'       => 'required|in:Visa,Mastercard',
            'fee'           => 'required|numeric|min:0',
            'delivery_days' => 'nullable|integer|min:1',
            'description'   => 'nullable|string|max:500',
            'is_active'     => 'sometimes|boolean',
        ]);

        $validated['is_active']     = $request->has('is_active');
        $validated['delivery_days'] = $validated['type'] === 'physical' ? $validated['delivery_days'] : null;

        CardType::create($validated);

        return redirect()->route('admin.cards.index', ['tab' => 'types'])->with('success', 'Card type created successfully.');
    }

    public function editType(CardType $cardType)
    {
        $settings = Settings::find(1);
        $title    = 'Edit Card Type';
        return view('admin.cards.type_form', compact('settings', 'title', 'cardType'));
    }

    public function updateType(Request $request, CardType $cardType)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'type'          => 'required|in:virtual,physical',
            'network'       => 'required|in:Visa,Mastercard',
            'fee'           => 'required|numeric|min:0',
            'delivery_days' => 'nullable|integer|min:1',
            'description'   => 'nullable|string|max:500',
        ]);

        $validated['is_active']     = $request->has('is_active');
        $validated['delivery_days'] = $validated['type'] === 'physical' ? $validated['delivery_days'] : null;

        $cardType->update($validated);

        return redirect()->route('admin.cards.index', ['tab' => 'types'])->with('success', 'Card type updated successfully.');
    }

    public function toggleType(CardType $cardType)
    {
        $cardType->update(['is_active' => !$cardType->is_active]);
        $state = $cardType->is_active ? 'enabled' : 'disabled';
        return back()->with('success', "Card type {$state}.");
    }

    // ──────────────────────────────────────
    //  CARD APPLICATION DETAIL
    // ──────────────────────────────────────

    public function show(Card $card)
    {
        $settings = Settings::find(1);
        $title    = 'Card #' . $card->id;
        $card->load(['user', 'cardType', 'transactions' => fn($q) => $q->latest()]);
        return view('admin.cards.show', compact('settings', 'title', 'card'));
    }

    // ──────────────────────────────────────
    //  APPROVE — generate card details
    // ──────────────────────────────────────

    public function approve(Request $request, Card $card)
    {
        if ($card->status !== 'pending') {
            return back()->with('error', 'Card is not in pending state.');
        }

        DB::transaction(function () use ($card) {
            $user = User::lockForUpdate()->find($card->user_id);

            // Deduct application fee if any
            if ($card->cardType->fee > 0) {
                if ($user->available_bal < $card->cardType->fee) {
                    throw new \Exception('User has insufficient balance to cover the card fee.');
                }
                $user->decrement('account_bal', $card->cardType->fee);

                CardTransaction::create([
                    'card_id'     => $card->id,
                    'user_id'     => $card->user_id,
                    'type'        => 'fee',
                    'amount'      => $card->cardType->fee,
                    'description' => 'Card issuance fee',
                    'status'      => 'completed',
                    'reference'   => 'FEE-' . strtoupper(Str::random(12)),
                ]);
            }

            // Generate card details
            $card_number  = implode(' ', str_split(str_pad(random_int(0, 9999999999999999), 16, '0', STR_PAD_LEFT), 4));
            $cvv          = str_pad(random_int(0, 999), 3, '0', STR_PAD_LEFT);
            $issued_at    = Carbon::now();
            $expires_at   = Carbon::now()->addYears(3);

            $card->update([
                'status'       => 'active',
                'card_number'  => $card_number,
                'cvv'          => $cvv,
                'expiry_month' => $issued_at->format('m'),
                'expiry_year'  => $expires_at->format('Y'),
                'issued_at'    => $issued_at,
                'expires_at'   => $expires_at,
            ]);
        });

        // Notify user
        try {
            NotificationService::notifyUser(
                $card->user,
                'card',
                'Card Approved',
                "Your {$card->cardType->name} card has been approved and is now active.",
                route('cards.show', $card->id)
            );
        } catch (\Exception $e) {
            Log::warning('Card approval notification failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Card approved and issued successfully.');
    }

    // ──────────────────────────────────────
    //  REJECT
    // ──────────────────────────────────────

    public function reject(Request $request, Card $card)
    {
        if ($card->status !== 'pending') {
            return back()->with('error', 'Card is not in pending state.');
        }

        $card->update(['status' => 'rejected']);

        try {
            NotificationService::notifyUser(
                $card->user,
                'card',
                'Card Application Rejected',
                "Your application for a {$card->cardType->name} card was not approved.",
                route('cards.index')
            );
        } catch (\Exception $e) {
            Log::warning('Card rejection notification failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Card application rejected.');
    }

    // ──────────────────────────────────────
    //  FREEZE / UNFREEZE
    // ──────────────────────────────────────

    public function freeze(Card $card)
    {
        if ($card->status !== 'active') {
            return back()->with('error', 'Only active cards can be frozen.');
        }
        $card->update(['status' => 'frozen']);
        return back()->with('success', 'Card frozen.');
    }

    public function unfreeze(Card $card)
    {
        if ($card->status !== 'frozen') {
            return back()->with('error', 'Card is not frozen.');
        }
        $card->update(['status' => 'active']);
        return back()->with('success', 'Card unfrozen and set to active.');
    }

    // ──────────────────────────────────────
    //  CANCEL
    // ──────────────────────────────────────

    public function cancel(Card $card)
    {
        if (!in_array($card->status, ['active', 'frozen'])) {
            return back()->with('error', 'Card cannot be cancelled in its current state.');
        }
        $card->update(['status' => 'cancelled']);
        return back()->with('success', 'Card cancelled.');
    }

    // ──────────────────────────────────────
    //  FUND (admin credits card balance)
    // ──────────────────────────────────────

    public function fund(Request $request, Card $card)
    {
        $request->validate([
            'amount'      => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ]);

        if (!in_array($card->status, ['active', 'frozen'])) {
            return back()->with('error', 'Cannot fund a card in its current state.');
        }

        DB::transaction(function () use ($request, $card) {
            $card->increment('balance', $request->amount);

            CardTransaction::create([
                'card_id'     => $card->id,
                'user_id'     => $card->user_id,
                'type'        => 'credit',
                'amount'      => $request->amount,
                'description' => $request->description ?: 'Admin credit',
                'status'      => 'completed',
                'reference'   => 'ADM-FUND-' . strtoupper(Str::random(10)),
            ]);
        });

        return back()->with('success', 'Card funded successfully.');
    }

    // ──────────────────────────────────────
    //  DEBIT (admin debits card balance)
    // ──────────────────────────────────────

    public function debit(Request $request, Card $card)
    {
        $request->validate([
            'amount'      => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ]);

        if (!in_array($card->status, ['active', 'frozen'])) {
            return back()->with('error', 'Cannot debit a card in its current state.');
        }

        if ($card->balance < $request->amount) {
            return back()->with('error', 'Debit amount exceeds card balance.');
        }

        DB::transaction(function () use ($request, $card) {
            $card->decrement('balance', $request->amount);

            CardTransaction::create([
                'card_id'     => $card->id,
                'user_id'     => $card->user_id,
                'type'        => 'debit',
                'amount'      => $request->amount,
                'description' => $request->description ?: 'Admin debit',
                'status'      => 'completed',
                'reference'   => 'ADM-DEB-' . strtoupper(Str::random(10)),
            ]);
        });

        return back()->with('success', 'Card debited successfully.');
    }

    // ──────────────────────────────────────
    //  EDIT — admin edits card details
    // ──────────────────────────────────────

    public function edit(Card $card)
    {
        $settings = Settings::find(1);
        $title    = 'Edit Card #' . $card->id;
        $card->load(['user', 'cardType']);
        return view('admin.cards.edit', compact('settings', 'title', 'card'));
    }

    public function update(Request $request, Card $card)
    {
        $validated = $request->validate([
            'card_holder'     => 'required|string|max:100',
            'card_number'     => 'nullable|string|max:25',
            'expiry_month'    => ['nullable', 'string', 'regex:/^\d{1,2}$/', 'min:1', 'max:12'],
            'expiry_year'     => ['nullable', 'string', 'regex:/^\d{2,4}$/'],
            'cvv'             => ['nullable', 'string', 'regex:/^\d{3,4}$/'],
            'balance'         => 'required|numeric|min:0',
            'status'          => 'required|in:pending,active,frozen,cancelled,rejected',
            'tracking_number' => 'nullable|string|max:100',
        ]);

        // Don't overwrite sensitive fields with blank — only update if a value was actually submitted
        if (empty($validated['card_number'])) {
            unset($validated['card_number']);
        } else {
            $validated['card_number'] = preg_replace('/\s+/', '', $validated['card_number']);
        }
        if (empty($validated['cvv'])) {
            unset($validated['cvv']);
        }
        if (empty($validated['expiry_month'])) {
            unset($validated['expiry_month']);
        } else {
            $validated['expiry_month'] = str_pad($validated['expiry_month'], 2, '0', STR_PAD_LEFT);
        }
        if (empty($validated['expiry_year'])) {
            unset($validated['expiry_year']);
        }

        // Build audit description
        $changed = [];
        $track   = ['card_holder', 'card_number', 'expiry_month', 'expiry_year', 'cvv', 'balance', 'status', 'tracking_number'];
        foreach ($track as $field) {
            if (array_key_exists($field, $validated) && (string) $card->{$field} !== (string) $validated[$field]) {
                $changed[] = str_replace('_', ' ', $field);
            }
        }

        $card->update($validated);

        if (!empty($changed)) {
            CardTransaction::create([
                'card_id'     => $card->id,
                'user_id'     => $card->user_id,
                'type'        => 'admin_edit',
                'amount'      => 0,
                'description' => 'Admin updated: ' . implode(', ', $changed),
                'status'      => 'completed',
                'reference'   => 'ADM-EDIT-' . strtoupper(Str::random(10)),
            ]);
        }

        return redirect()->route('admin.cards.show', $card)->with('success', 'Card details updated.');
    }
}
