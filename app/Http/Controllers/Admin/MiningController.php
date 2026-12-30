<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MiningPlan;
use App\Models\MiningSubscription;
use App\Models\Tp_Transaction;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class MiningController extends Controller
{
    // ── Plans ──────────────────────────────────────────────────────────

    public function plans()
    {
        $plans = MiningPlan::withCount(['subscriptions as active_subscribers_count' => function ($q) {
            $q->where('status', 'active');
        }])->orderBy('sort_order')->paginate(20);

        $totalPlans          = MiningPlan::count();
        $activePlans         = MiningPlan::where('is_active', true)->count();
        $totalSubscribers    = MiningSubscription::where('status', 'active')->count();
        $totalInvested       = MiningSubscription::where('status', 'active')->sum('invested_amount');

        $title = 'Manage Mining Plans';
        return view('admin.mining.plans', compact(
            'title', 'plans', 'totalPlans', 'activePlans', 'totalSubscribers', 'totalInvested'
        ));
    }

    public function createPlan()
    {
        $title = 'Create Mining Plan';
        return view('admin.mining.create-plan', compact('title'));
    }

    public function storePlan(Request $request)
    {
        $request->validate([
            'name'                => 'required|string|max:255',
            'description'         => 'nullable|string|max:5000',
            'hashrate'            => 'required|string|max:100',
            'min_investment'      => 'required|numeric|min:1',
            'max_investment'      => 'nullable|numeric|min:1',
            'daily_roi_percentage'=> 'required|numeric|min:0.01|max:100',
            'duration_days'       => 'required|integer|min:1|max:3650',
            'sort_order'          => 'nullable|integer|min:0',
            'icon_color'          => 'nullable|string|max:20',
        ]);

        MiningPlan::create([
            'name'                => $request->name,
            'description'         => $request->description,
            'hashrate'            => $request->hashrate,
            'min_investment'      => $request->min_investment,
            'max_investment'      => $request->max_investment,
            'daily_roi_percentage'=> $request->daily_roi_percentage,
            'duration_days'       => $request->duration_days,
            'is_active'           => $request->has('is_active'),
            'sort_order'          => $request->sort_order ?? 0,
            'icon_color'          => $request->icon_color ?? '#4a6cf7',
        ]);

        return redirect()->route('admin.mining.plans')->with('success', 'Mining plan created successfully.');
    }

    public function editPlan($id)
    {
        $plan = MiningPlan::findOrFail($id);
        $title = 'Edit Plan: ' . $plan->name;
        return view('admin.mining.edit-plan', compact('title', 'plan'));
    }

    public function updatePlan(Request $request, $id)
    {
        $request->validate([
            'name'                => 'required|string|max:255',
            'description'         => 'nullable|string|max:5000',
            'hashrate'            => 'required|string|max:100',
            'min_investment'      => 'required|numeric|min:1',
            'max_investment'      => 'nullable|numeric|min:1',
            'daily_roi_percentage'=> 'required|numeric|min:0.01|max:100',
            'duration_days'       => 'required|integer|min:1|max:3650',
            'sort_order'          => 'nullable|integer|min:0',
            'icon_color'          => 'nullable|string|max:20',
        ]);

        $plan = MiningPlan::findOrFail($id);
        $plan->update([
            'name'                => $request->name,
            'description'         => $request->description,
            'hashrate'            => $request->hashrate,
            'min_investment'      => $request->min_investment,
            'max_investment'      => $request->max_investment,
            'daily_roi_percentage'=> $request->daily_roi_percentage,
            'duration_days'       => $request->duration_days,
            'is_active'           => $request->has('is_active'),
            'sort_order'          => $request->sort_order ?? 0,
            'icon_color'          => $request->icon_color ?? '#4a6cf7',
        ]);

        return redirect()->route('admin.mining.plans')->with('success', 'Mining plan updated successfully.');
    }

    public function destroyPlan($id)
    {
        $plan = MiningPlan::findOrFail($id);

        $activeCount = MiningSubscription::where('mining_plan_id', $id)->where('status', 'active')->count();
        if ($activeCount > 0) {
            return redirect()->back()->with('message', 'Cannot delete plan with ' . $activeCount . ' active subscriber(s).');
        }

        $plan->delete();

        return redirect()->route('admin.mining.plans')->with('success', 'Mining plan deleted.');
    }

    // ── Subscriptions ──────────────────────────────────────────────────

    public function subscriptions(Request $request)
    {
        $query = MiningSubscription::with(['user', 'plan']);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($u) use ($search) {
                $u->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $subscriptions  = $query->orderByDesc('created_at')->paginate(20);
        $totalActive    = MiningSubscription::where('status', 'active')->count();
        $totalInvested  = MiningSubscription::where('status', 'active')->sum('invested_amount');
        $totalProfit    = MiningSubscription::sum('accumulated_profit');
        $totalSettled   = MiningSubscription::whereIn('status', ['settled', 'completed', 'stopped'])->count();

        $title = 'Mining Subscriptions';
        return view('admin.mining.subscriptions', compact(
            'title', 'subscriptions', 'totalActive', 'totalInvested', 'totalProfit', 'totalSettled',
        ) + ['currentStatus' => $request->status ?? 'all', 'currentSearch' => $request->search ?? '']);
    }

    public function adjustProfit(Request $request, $id)
    {
        $request->validate([
            'admin_profit_adjustment' => 'required|numeric',
            'admin_notes'             => 'nullable|string|max:2000',
        ]);

        $subscription = MiningSubscription::findOrFail($id);
        $subscription->admin_profit_adjustment = $request->admin_profit_adjustment;

        if ($request->filled('admin_notes')) {
            $subscription->admin_notes = $request->admin_notes;
        }

        $subscription->save();

        return redirect()->back()->with('success', 'Profit adjustment saved.');
    }

    public function settleSubscription($id)
    {
        $subscription = MiningSubscription::findOrFail($id);

        if (!$subscription->isSettleable()) {
            return redirect()->back()->with('message', 'This subscription cannot be settled.');
        }

        $payout = $subscription->totalPayout();
        $user   = $subscription->user;

        if ($user) {
            $user->account_bal += $payout;
            $user->roi = ($user->roi ?? 0) + $subscription->accumulated_profit + $subscription->admin_profit_adjustment;
            $user->save();

            Tp_Transaction::create([
                'user'   => $user->id,
                'plan'   => 'Mining: ' . ($subscription->plan->name ?? 'Plan'),
                'amount' => $payout,
                'type'   => 'Mining Profit',
            ]);

            NotificationService::notifyUser(
                $user,
                'mining',
                'Mining Settled',
                'Your mining subscription has been settled. $' . number_format($payout, 2) . ' has been credited to your balance.',
                url('dashboard/mining')
            );
        }

        $subscription->status     = 'settled';
        $subscription->settled_by = 'admin';
        $subscription->settled_at = now();
        $subscription->save();

        if ($subscription->plan) {
            $subscription->plan->decrement('subscribers_count');
        }

        return redirect()->back()->with('success', 'Subscription settled. $' . number_format($payout, 2) . ' credited to user.');
    }

    public function bulkSettle(Request $request)
    {
        $request->validate([
            'subscription_ids'   => 'required|array',
            'subscription_ids.*' => 'integer|exists:mining_subscriptions,id',
        ]);

        $settled       = 0;
        $subscriptions = MiningSubscription::whereIn('id', $request->subscription_ids)->get();

        foreach ($subscriptions as $subscription) {
            if (!$subscription->isSettleable()) {
                continue;
            }

            $payout = $subscription->totalPayout();
            $user   = $subscription->user;

            if ($user) {
                $user->account_bal += $payout;
                $user->roi = ($user->roi ?? 0) + $subscription->accumulated_profit + $subscription->admin_profit_adjustment;
                $user->save();

                Tp_Transaction::create([
                    'user'   => $user->id,
                    'plan'   => 'Mining: ' . ($subscription->plan->name ?? 'Plan'),
                    'amount' => $payout,
                    'type'   => 'Mining Profit',
                ]);
            }

            $subscription->status     = 'settled';
            $subscription->settled_by = 'admin';
            $subscription->settled_at = now();
            $subscription->save();

            if ($subscription->plan) {
                $subscription->plan->decrement('subscribers_count');
            }

            $settled++;
        }

        return redirect()->back()->with('success', $settled . ' subscription(s) settled.');
    }
}
