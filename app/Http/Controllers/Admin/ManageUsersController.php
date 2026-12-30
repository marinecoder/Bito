<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Settings;
use App\Models\Plans;
use App\Models\Agent;
use App\Models\User_plans;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\Tp_Transaction;
use App\Models\Activity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Mail\NewNotification;
use App\Models\Kyc;
use App\Models\Bid;
use App\Models\Loan;
use App\Models\NFT;
use App\Models\SignalSubscription;
use App\Models\Trade;
use App\Models\User_Signal_Subscription;
use App\Models\Mt4Details;
use App\Models\Wallets;
use App\Traits\PingServer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Services\NotificationService;

class ManageUsersController extends Controller
{
    use PingServer;

    // See user wallet balances
    public function loginactivity($id)
    {

        $user = User::where('id', $id)->first();

        return view('admin.Users.loginactivity', [
            'activities' => Activity::where('user', $id)->orderByDesc('id')->get(),
            'title' => "$user->name login activities",
            'user' => $user,
        ]);
    }

    public function showUsers($id)
    {
        $user = User::where('id', $id)->first();
        $ref = User::whereNull('ref_by')->where('id', '!=', $id)->get();

        return view('admin.Users.referral', [
            'title' => "Add users to $user->name referral list",
            'user' => $user,
            'ref' => $ref,
        ]);
    }

    public function fetchUsers()
    {
        $users = User::orderByDesc('id')->get();
        return response()->json([
            'message' => 'Success',
            'data' => $users,
            'code' => 200
        ]);
    }


    public function addReferral(Request $request)
    {
        $user = User::where('id', $request->user_id)->first();
        $ref = User::where('id', $request->ref_id)->first();

        $ref->ref_by = $user->id;
        $ref->save();
        return redirect()->back()
            ->with('success', "$ref->name is now referred by $user->name successfully");
    }

    public function clearactivity($id)
    {
        $activities = Activity::where('user', $id)->get();

        if (count($activities) > 0) {
            foreach ($activities as $act) {
                Activity::where('id', $act->id)->delete();
            }
            return redirect()->back()
                ->with('success', 'Activity Cleared Successfully!');
        }
        return redirect()->back()
            ->with('message', 'No Activity to clear!');
    }

    public function markplanas($status, $id)
    {
        User_plans::where('id', $id)->update([
            'active' => $status,
        ]);
        return redirect()->back()
            ->with('success', "Plan Active state changed to $status");
    }

    public function viewuser($id)
    {
        $user = User::where('id', $id)->first();
        if (!$user) {
            return redirect()->route('manageusers')->with('message', 'User not found or has been deleted.');
        }
        return view('admin.Users.userdetails', [
            'user' => $user,
            'pl' => Plans::orderByDesc('id')->get(),
            'wallets' => Wallets::where('user', $id)->orderByDesc('id')->get(),
            'title' => "Manage $user->name",
        ]);
    }
    //block user
    public function ublock($id)
    {
        User::where('id', $id)->update([
            'status' => 'blocked',
        ]);
        return redirect()->back()->with('success', 'Action Sucessful!');
    }

    //unblock user
    public function unblock($id)
    {
        User::where('id', $id)->update([
            'status' => 'active',
        ]);
        return redirect()->back()->with('success', 'Action Sucessful!');
    }

    //Turn on/off user trade
    public function usertrademode($id, $action)
    {
        if ($action == "on") {
            $action = "on";
        } elseif ($action == "off") {
            $action = "off";
        } else {
            return redirect() - back()->with('message', "Unknown action!");
        }

        User::where('id', $id)->update([
            'trade_mode' => $action,
        ]);
        return redirect()->back()->with('success', "User trade mode has been turned $action.");
    }

    public function userwalletstatus($id, $action)
    {
        if ($action !== 'on' && $action !== 'off') {
            return redirect()->back()->with('message', 'Unknown action!');
        }

        User::where('id', $id)->update([
            'wallet_connect_status' => $action,
        ]);
        return redirect()->back()->with('success', "User wallet connect has been turned $action.");
    }

    //Manually Verify users email
    public function emailverify($id)
    {
        User::where('id', $id)->update([
            'email_verified_at' => \Carbon\Carbon::now(),
        ]);
        return redirect()->back()->with('success', 'User Email have been verified');
    }

    //Reset Password
    public function resetpswd($id)
    {
        User::where('id', $id)
            ->update([
                'password' => Hash::make('user01236'),
            ]);
        return redirect()->back()->with('success', 'Password has been reset to default');
    }

    //Clear user Account
    public function clearacct(Request $request, $id)
    {
        $settings = Settings::where('id', 1)->first();

        $deposits = Deposit::where('user', $id)->get();
        if (!empty($deposits)) {
            foreach ($deposits as $deposit) {
                Deposit::where('id', $deposit->id)->delete();
            }
        }

        $withdrawals = Withdrawal::where('user', $id)->get();
        if (!empty($withdrawals)) {
            foreach ($withdrawals as $withdrawal) {
                Withdrawal::where('id', $withdrawal->id)->delete();
            }
        }

        User::where('id', $id)->update([
            'account_bal' => '0',
            'roi' => '0',
            'bonus' => '0',
            'ref_bonus' => '0',
        ]);
        return redirect()->back()->with('success', "Account cleared to $settings->currency 0.00");
    }

    //Access users account
    public function switchuser($id)
    {
        $user = User::where('id', $id)->first();
        Auth::loginUsingId($user->id, true);
        return redirect()->route('dashboard')->with('success', "You are logged in as $user->name !");
    }

    //Manually Add Trading History to Users Route
    public function addHistory(Request $request)
    {
        Tp_Transaction::create([
            'user' => $request->user_id,
            'plan' => $request->plan,
            'amount' => $request->amount,
            'type' => $request->type,
        ]);
        $user = User::where('id', $request->user_id)->first();
        $user_bal = $user->account_bal;

        if (isset($request['amount']) > 0) {
            User::where('id', $request->user_id)
                ->update([
                    'account_bal' => $user_bal + $request->amount,
                ]);
        }
        $user_roi = $user->roi;
        if (isset($request['type']) == "ROI") {
            User::where('id', $request->user_id)
                ->update([
                    'roi' => $user_roi + $request->amount,
                ]);
        }

        $user->refresh();
        NotificationService::notifyUser($user, 'account', 'Account Credited', 'Your account has been credited with $' . number_format($request->amount, 2) . ' (' . ($request->type ?? 'Manual') . ').', url('dashboard/accounthistory'));

        return redirect()->back()
            ->with('success', 'Action Sucessful!');
    }


    //Delete user (cascades to all related records)
    public function delsystemuser($id)
    {
        $deleted = User::deleteWithRecords((int) $id, [192]);

        if (! $deleted) {
            return redirect()->route('manageusers')
                ->with('error', 'User could not be deleted.');
        }

        return redirect()->route('manageusers')
            ->with('success', 'User Account and all associated records deleted successfully!');
    }

    /**
     * Bulk action endpoint for the manage-users listing.
     * Supports: delete, clear, addroi, topup.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'bulk_action' => 'required|in:delete,clear,addroi,topup',
            'ids'         => 'required|array|min:1',
            'ids.*'       => 'integer',
        ]);

        $ids = collect($request->input('ids'))
            ->map(fn ($v) => (int) $v)
            ->reject(fn ($v) => $v === 192 || $v <= 0)
            ->values()
            ->all();

        if (empty($ids)) {
            return redirect()->route('manageusers')->with('error', 'No valid users selected.');
        }

        switch ($request->input('bulk_action')) {
            case 'delete':
                foreach ($ids as $uid) {
                    User::deleteWithRecords($uid, [192]);
                }
                break;

            case 'clear':
                Deposit::whereIn('user', $ids)->delete();
                Withdrawal::whereIn('user', $ids)->delete();
                User::whereIn('id', $ids)->update([
                    'account_bal' => 0,
                    'roi'         => 0,
                    'bonus'       => 0,
                    'ref_bonus'   => 0,
                ]);
                break;

            case 'addroi':
                $request->validate([
                    'plan'        => 'required|exists:plans,id',
                    'datecreated' => 'required|date',
                ]);
                $plan = Plans::find($request->input('plan'));
                $when = \Carbon\Carbon::parse($request->input('datecreated'));
                User::whereIn('id', $ids)->chunkById(100, function ($users) use ($plan, $when) {
                    foreach ($users as $user) {
                        $userplans = User_plans::where('user', $user->id)
                            ->where('plan', $plan->id)
                            ->where('active', 'yes')
                            ->get();
                        foreach ($userplans as $uplan) {
                            $amount = $uplan->amount * $plan->increment_amount / 100;
                            Tp_Transaction::create([
                                'user'         => $user->id,
                                'plan'         => $plan->name,
                                'amount'       => $amount,
                                'type'         => 'ROI',
                                'user_plan_id' => $uplan->id,
                                'created_at'   => $when,
                                'updated_at'   => $when,
                            ]);
                            User::where('id', $user->id)->update([
                                'roi'         => $user->roi + $amount,
                                'account_bal' => $user->account_bal + $amount,
                            ]);
                            $uplan->profit_earned = $uplan->profit_earned + $amount;
                            $uplan->save();
                        }
                    }
                });
                break;

            case 'topup':
                $request->validate([
                    'topamount'  => 'required|numeric|min:0',
                    'topcolumn'  => 'required|in:Bonus,balance',
                    'toptype'    => 'required|in:Credit,Debit',
                ]);
                $amount = (float) $request->input('topamount');
                $col    = $request->input('topcolumn');
                $type   = $request->input('toptype');
                foreach (User::whereIn('id', $ids)->get() as $user) {
                    if ($type === 'Credit') {
                        if ($col === 'Bonus') {
                            $user->update([
                                'bonus'       => $user->bonus + $amount,
                                'account_bal' => $user->account_bal + $amount,
                            ]);
                        } else {
                            $user->update(['account_bal' => $user->account_bal + $amount]);
                        }
                        Tp_Transaction::create([
                            'user'   => $user->id,
                            'plan'   => 'Credit',
                            'amount' => $amount,
                            'type'   => $col,
                        ]);
                    } else {
                        if ($col === 'Bonus' && $user->bonus >= $amount) {
                            $user->update([
                                'bonus'       => $user->bonus - $amount,
                                'account_bal' => $user->account_bal - $amount,
                            ]);
                        } elseif ($col === 'balance' && $user->account_bal >= $amount) {
                            $user->update(['account_bal' => $user->account_bal - $amount]);
                        }
                        Tp_Transaction::create([
                            'user'   => $user->id,
                            'plan'   => 'Credit reversal',
                            'amount' => $amount,
                            'type'   => $col,
                        ]);
                    }
                }
                break;
        }

        return redirect()->route('manageusers')->with('success', 'Bulk action applied successfully.');
    }

    //update users info
    public function edituser(Request $request)
    {

        User::where('id', $request['user_id'])
            ->update([
                'name' => $request['name'],
                'email' => $request['email'],
                'country' => $request['country'],
                'username' => $request['username'],
                'phone' => $request['phone'],
                'win_rate' => $request->win_rate,
                'ref_link' => $request['ref_link'],
            ]);
        return redirect()->back()->with('success', 'User details updated Successfully!');
    }


 public function notify(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'banner_type' => 'required|in:success,warning,danger',
        ]);

        $user = User::find($request['user_id']);
        if ($user) {
            $user->update([
                'dashboard_banner_message' => $request['notify'],
                'dashboard_banner_type' => $request['banner_type'],
                'dashboard_banner_enabled' => $request->has('banner_enabled') ? true : false,
            ]);
        }

        return redirect()->back()->with('success', 'Dashboard banner updated successfully!');
    }


    public function winRate(Request $request)
    {

        User::where('id', $request['user_id'])
            ->update([
                'win_rate' => $request['winrate'],



            ]);
        return redirect()->back()->with('success', 'Win Rate Updated Successfully!');
    }

    public function signalStrength(Request $request)
    {
        $request->validate([
            'signal_strength_score' => 'required|integer|min:0|max:100',
            'user_id' => 'required|exists:users,id',
        ]);

        User::where('id', $request['user_id'])
            ->update([
                'signal_strength_enabled' => $request->has('signal_strength_enabled') ? true : false,
                'signal_strength_score' => $request['signal_strength_score'],
            ]);

        return redirect()->back()->with('success', 'Signal Strength Updated Successfully!');
    }

    public function tradingProgress(Request $request)
    {
        $request->validate([
            'trading_progress_score' => 'required|integer|min:0|max:100',
            'user_id' => 'required|exists:users,id',
        ]);

        User::where('id', $request['user_id'])
            ->update([
                'trading_progress_enabled' => $request->has('trading_progress_enabled') ? true : false,
                'trading_progress_score' => $request['trading_progress_score'],
            ]);

        return redirect()->back()->with('success', 'Trading Progress Updated Successfully!');
    }



    public function withdrawalcode(Request $request)
    {
        $data = [];

        for ($i = 1; $i <= 5; $i++) {
            $enabled = $request->has("code{$i}_enabled");
            $data["code{$i}_enabled"] = $enabled;
            $data["code{$i}"] = $request->input("code{$i}");
            $data["code{$i}_label"] = $request->input("code{$i}_label") ?: $this->defaultCodeLabel($i);

            // If enabled, code value must not be empty
            if ($enabled && empty($request->input("code{$i}"))) {
                return redirect()->back()->with('message', "Code {$i} is enabled but has no value set.");
            }
        }

        User::where('id', $request['user_id'])->update($data);

        return redirect()->back()->with('success', 'Withdrawal Code Updated Successfully!');
    }

    private function defaultCodeLabel($step)
    {
        $labels = [
            1 => 'Broker Commission Fee Code',
            2 => 'Anti-Theft Security Code',
            3 => 'IMF Code',
            4 => 'Cost of Transfer Code',
            5 => 'Taxation Code',
        ];
        return $labels[$step] ?? "Code {$step}";
    }

    //Send mail to one user
    public function sendmailtooneuser(Request $request)
    {

        $mailduser = User::where('id', $request->user_id)->first();
        try {
            Mail::to($mailduser->email)->send(new NewNotification($request->message, $request->subject, $mailduser->name));
        } catch (\Exception $e) {
            Log::error('Send mail to user failed: ' . $e->getMessage());
        }

        NotificationService::notifyUser($mailduser, 'account', $request->subject, $request->message, url('dashboard'));

        return redirect()->back()->with('success', 'Your message was sent successfully!');
    }

    // Send Mail to all users
    public function sendmailtoall(Request $request)
    {

        if ($request->category == "All") {
            User::select(['email', 'id'])->chunkById(100, function ($users) use ($request) {
                foreach ($users as $user) {
                    try {
                        Mail::to($user->email)->send(new NewNotification($request->message, $request->subject, $request->title, null, null, $request->greet));
                    } catch (\Exception $e) {
                        Log::error('Bulk mail to ' . $user->email . ' failed: ' . $e->getMessage());
                    }
                }
            });
        } elseif ($request->category == "No active plans") {
            User::whereDoesntHave('plans', function (Builder $query) {
                $query->where('active', '!=', 'yes');
            })->select(['email', 'id'])->chunkById(100, function ($users) use ($request) {
                foreach ($users as $user) {
                    try {
                        Mail::to($user->email)->send(new NewNotification($request->message, $request->subject, $request->title, null, null, $request->greet));
                    } catch (\Exception $e) {
                        Log::error('Bulk mail to ' . $user->email . ' failed: ' . $e->getMessage());
                    }
                }
            });
        } elseif ($request->category == "No deposit") {
            User::doesntHave('dp')->select(['email', 'id'])->chunkById(100, function ($users) use ($request) {
                foreach ($users as $user) {
                    try {
                        Mail::to($user->email)->send(new NewNotification($request->message, $request->subject, $request->title, null, null, $request->greet));
                    } catch (\Exception $e) {
                        Log::error('Bulk mail to ' . $user->email . ' failed: ' . $e->getMessage());
                    }
                }
            });
        } elseif ($request->category == "Select Users") {
            DB::table('users')
                ->whereIn('id', array_column($request->users, null))
                ->select(['email', 'id'])
                ->chunkById(100, function ($users) use ($request) {
                    foreach ($users as $user) {
                        try {
                            Mail::to($user->email)->send(new NewNotification($request->message, $request->subject, $request->title, null, null, $request->greet));
                        } catch (\Exception $e) {
                            Log::error('Bulk mail to ' . $user->email . ' failed: ' . $e->getMessage());
                        }
                    }
                });
        }

        return redirect()->back()->with('success', 'Your message was sent successfully!');
    }

    // Delete User investment Plan
    public function deleteplan($id)
    {
        User_plans::where('id', $id)->delete();
        return redirect()->back()->with('success', 'User Plan deleted successfully!');
    }

    public function saveuser(Request $request)
    {

        $request->validate([
            'name' => 'required|max:255',
            'username' => 'required|unique:users,username',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:6',
        ]);

        $thisid = DB::table('users')->insertGetId([
            'name' => $request['name'],
            'email' => $request['email'],
            'ref_by' => NULL,
            'username' => $request['username'],
            'password' => Hash::make($request->password),
            'created_at' => \Carbon\Carbon::now(),
            'updated_at' => \Carbon\Carbon::now(),
        ]);

        //assign referal link to user
        $settings = Settings::where('id', '=', '1')->first();
        $user = User::where('id', $thisid)->first();

        User::where('id', $thisid)
            ->update([
                'ref_link' => $settings->site_address . '/ref/' . $user->username,
            ]);
        return redirect()->back()->with('success', 'User created Sucessfully!');
    }

    /**
     * Show a user's connected wallet records.
     */
    public function userwallet($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->route('manageusers')->with('message', 'User not found or has been deleted.');
        }

        return view('admin.Users.userwallet', [
            'title' => 'Wallet - ' . $user->name,
            'user' => $user,
            'wallets' => Wallets::where('user', $id)->orderByDesc('id')->get(),
        ]);
    }

    /**
     * Legacy AJAX/table sorting endpoint. Redirects to the modern users table
     * with the requested sort order applied.
     */
    public function getusers($num, $item, $order)
    {
        $allowedSort = ['id', 'name', 'email', 'created_at'];
        $sort = in_array($item, $allowedSort, true) ? $item : 'id';
        $dir = strtolower((string) $order) === 'asc' ? 'asc' : 'desc';

        return redirect()->route('manageusers', [
            'sort' => $sort,
            'dir' => $dir,
            'page' => max(1, (int) $num),
        ]);
    }

    /**
     * Approve a pending user investment plan.
     */
    public function approvePlan($id)
    {
        $plan = User_plans::find($id);

        if (!$plan) {
            return redirect()->back()->with('message', 'Investment plan not found.');
        }

        $plan->active = 'yes';
        if (!$plan->activated_at) {
            $plan->activated_at = now();
        }
        $plan->save();

        return redirect()->back()->with('success', 'Investment plan approved successfully.');
    }
}
