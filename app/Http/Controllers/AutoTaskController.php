<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Settings;
use App\Models\Plans;
use App\Models\User_plans;
use App\Models\Tp_Transaction;
use App\Models\RealEstateInvestment;
use App\Mail\NewRoi;
use App\Mail\endplan;
use App\Mail\NewNotification;
use App\Models\Mt4Details;
use App\Services\NotificationService;
use App\Traits\BinanceApi;
use App\Traits\Coinpayment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AutoTaskController extends Controller
{
    use Coinpayment, BinanceApi;
    /*
        Automatic toup
        calculate top up earnings and
        auto increment earnings after the increment time
    */

    public function autotopup()
    {
        // automatic roi
        $this->automaticRoi();

        // real estate roi
        $this->realEstateRoi();

        // check for subscription expiration
        // $this->checkSubscription();

        //do auto confirm payments
        // $this->queryOrder();
        // return $this->cpaywithcp();
    }



    public function checkSubscription()
    {
        $subscriptions = Mt4Details::where('status', 'active')->get();
        $today = now();
        $settings = Settings::find(1);

        foreach ($subscriptions as $sub) {
            $endAt = Carbon::parse($sub->end_date);
            $remindAt = Carbon::parse($sub->reminded_at);
            $singleSub = Mt4Details::find($sub->id);
            $user = User::find($singleSub->client_id);

            if ($today->isSameDay($endAt) && $singleSub->status != 'Expired') {
                //mark sub as expired
                $singleSub->status = 'Expired';
                $singleSub->save();

                //send email to user
                $messageUser = "Your subscription with MT4-ID: $sub->mt4_id have expired. To enable us continue trading on this account, please renew your subcription. \r\n To renew your subcription, login to your $settings->site_name account, go to managed accounts page and click on the renew button on the affected account.";
                try {
                    Mail::to($user->email)->send(new NewNotification($messageUser, 'Your subscription have expired', $user->firstname));
                } catch (\Exception $e) {
                    Log::error('Subscription expired user email failed: ' . $e->getMessage());
                }

                // Send email to admin
                $messageAdmin = "Subscription with MT4-ID: $sub->mt4_id have expired and the user have been notified.";
                try {
                    Mail::to($settings->contact_email)->send(new NewNotification($messageAdmin, 'Your subscription have expired', 'Admin'));
                } catch (\Exception $e) {
                    Log::error('Subscription expired admin email failed: ' . $e->getMessage());
                }
            }

            if ($today->isSameDay($remindAt)) {
                // number of days for subscription to expire
                $daysLeft = $endAt->diffInDays($remindAt);

                //send email to user
                $message = "Your subscription with MT4-ID: $sub->mt4_id will expire in $daysLeft days. To avoid disconnection of your trading account, please renew your subcription before $endAt. \r\n To renew your subcription, login to your $settings->site_name account, go to managed accounts page and click on the renew button on the affected account.";
                try {
                    Mail::to($singleSub->tuser->email)->send(new NewNotification($message, 'Your subscription will expire soon', $singleSub->tuser->firstname));
                } catch (\Exception $e) {
                    Log::error('Subscription expiring soon email failed: ' . $e->getMessage());
                }

                $singleSub->reminded_at = $remindAt->addDay();   //2022-12-21 19:50:58
                $singleSub->save();
            }
        }
    }




    public function automaticRoi()
    {
        $settings = Settings::find(1);

        if (!$settings || $settings->trade_mode != 'on') {
            return;
        }

        // Get active user plans with eager loading
        $usersPlans = User_plans::where('active', 'yes')->with(['dplan', 'duser'])->get();
        $now = now();

        $getNextDrop = function ($lastGrowth, $interval) {
            $lg = Carbon::parse($lastGrowth)->copy();
            if ($interval == "Monthly") {
                return $lg->addDays(30);
            } elseif ($interval == "Weekly") {
                return $lg->addDays(7);
            } elseif ($interval == "Daily") {
                return $lg->addHours(24);
            } elseif ($interval == "Hourly") {
                return $lg->addMinutes(60);
            } elseif ($interval == "Every 30 Minutes") {
                return $lg->addMinutes(30);
            } else {
                return $lg->addMinutes(10);
            }
        };

        foreach ($usersPlans as $plan) {
            $dplan = $plan->dplan;
            $user  = $plan->duser;

            if (!$dplan || !$user) {
                continue;
            }

            if ($dplan->increment_type == "Percentage") {
                $increment = (floatval($plan->amount) * floatval($dplan->increment_amount)) / 100;
            } else {
                $increment = floatval($dplan->increment_amount);
            }

            $lastGrowth          = Carbon::parse($plan->last_growth ?? $plan->activated_at ?? $now);
            $nextDrop            = $getNextDrop($lastGrowth, $dplan->increment_interval);
            $totalIncrement      = 0;
            $cyclesProcessed     = 0;
            $currentProfitEarned = floatval($plan->profit_earned);

            while ($user->trade_mode == 'on' && $now->greaterThanOrEqualTo($nextDrop) && $lastGrowth->lessThan($plan->expire_date)) {
                if ($nextDrop->isWeekend() && $settings->weekend_trade != 'on') {
                    break;
                }

                $totalIncrement      += $increment;
                $currentProfitEarned += $increment;
                $cyclesProcessed++;

                $th               = new Tp_Transaction();
                $th->plan         = $dplan->name;
                $th->user         = $user->id;
                $th->amount       = $increment;
                $th->user_plan_id = $plan->id;
                $th->type         = "ROI";
                $th->save();

                $lastGrowth = $nextDrop->copy();
                $nextDrop   = $getNextDrop($lastGrowth, $dplan->increment_interval);

                if ($nextDrop->equalTo($lastGrowth)) {
                    break;
                }
            }

            if ($cyclesProcessed > 0) {
                User::where('id', $user->id)->update([
                    'roi'         => \DB::raw("roi + {$totalIncrement}"),
                    'account_bal' => \DB::raw("account_bal + {$totalIncrement}"),
                ]);

                User_plans::where('id', $plan->id)->update([
                    'last_growth'   => $lastGrowth,
                    'profit_earned' => $currentProfitEarned,
                ]);

                if ($user->sendroiemail == 'Yes') {
                    $date = Carbon::now()->toDateTimeString();
                    try {
                        Mail::to($user->email)->send(new NewRoi($user, $dplan->name, $totalIncrement, $date, 'New Return on Investment(ROI)'));
                    } catch (\Exception $e) {
                        Log::error('ROI email failed: ' . $e->getMessage());
                    }
                }

                NotificationService::notifyUser(
                    $user,
                    'investment',
                    'ROI Credited',
                    'You earned $' . number_format($totalIncrement, 2) . ' ROI from your ' . $dplan->name . ' plan.',
                    url('dashboard/accounthistory')
                );
            }

            // Handle plan expiration and capital release
            if ($now->greaterThan($plan->expire_date)) {
                if ($settings->return_capital) {
                    User::where('id', $plan->user)->update([
                        'account_bal' => \DB::raw("account_bal + {$plan->amount}"),
                    ]);

                    $th               = new Tp_Transaction();
                    $th->plan         = $dplan->name;
                    $th->user         = $plan->user;
                    $th->amount       = $plan->amount;
                    $th->user_plan_id = $plan->id;
                    $th->type         = "Investment capital";
                    $th->save();
                }

                User_plans::where('id', $plan->id)->update([
                    'active' => "expired",
                ]);

                if ($user->sendinvplanemail == "Yes") {
                    $objDemo                  = new \stdClass();
                    $objDemo->receiver_email  = $user->email;
                    $objDemo->receiver_plan   = $dplan->name;
                    $objDemo->received_amount = "$settings->currency$plan->amount";
                    $objDemo->sender          = $settings->site_name;
                    $objDemo->receiver_name   = $user->name;
                    $objDemo->date            = \Carbon\Carbon::now();
                    $objDemo->subject         = "Investment plan closed";
                    try {
                        Mail::to($user->email)->send(new endplan($objDemo));
                    } catch (\Exception $e) {
                        Log::error('Plan ended email failed: ' . $e->getMessage());
                    }
                }

                NotificationService::notifyUser(
                    $user,
                    'investment',
                    'Plan Matured',
                    'Your ' . $dplan->name . ' investment plan has matured and your capital has been returned.',
                    url('dashboard/accounthistory')
                );
            }
        }
    }

    /**
     * Automatic ROI distribution for real estate investments.
     * Mirrors automaticRoi() logic but for RealEstateInvestment records.
     */
    public function realEstateRoi()
    {
        $settings = Settings::find(1);

        if (!$settings || $settings->trade_mode !== 'on') {
            return;
        }

        $investments = RealEstateInvestment::where('status', 'active')
            ->with(['property', 'user'])
            ->get();

        $now = now();

        $getNextDrop = function ($lastGrowth, $interval) {
            $lg = Carbon::parse($lastGrowth)->copy();
            if ($interval === 'Monthly') {
                return $lg->addDays(30);
            } elseif ($interval === 'Weekly') {
                return $lg->addDays(7);
            } elseif ($interval === 'Daily') {
                return $lg->addHours(24);
            } else {
                return $lg->addMinutes(60);
            }
        };

        foreach ($investments as $inv) {
            $property = $inv->property;
            $user     = $inv->user;

            if (!$property || !$user) {
                continue;
            }

            $lastGrowth = Carbon::parse($inv->last_growth ?? $inv->activated_at ?? $now);
            $nextDrop   = $getNextDrop($lastGrowth, $property->increment_interval);

            if ($property->increment_type === 'Percentage') {
                $increment = ($inv->amount * floatval($property->increment_amount)) / 100;
            } else {
                $increment = floatval($property->increment_amount);
            }

            $totalIncrement      = 0;
            $cyclesProcessed     = 0;
            $currentProfitEarned = floatval($inv->profit_earned);

            while ($user->trade_mode === 'on' && $now->greaterThanOrEqualTo($nextDrop) && $lastGrowth->lessThan($inv->expire_date)) {
                if ($nextDrop->isWeekend() && $settings->weekend_trade !== 'on') {
                    break;
                }

                $totalIncrement      += $increment;
                $currentProfitEarned += $increment;
                $cyclesProcessed++;

                Tp_Transaction::create([
                    'user'   => $user->id,
                    'plan'   => $property->name,
                    'amount' => $increment,
                    'type'   => 'Real Estate ROI',
                ]);

                $lastGrowth = $nextDrop->copy();
                $nextDrop   = $getNextDrop($lastGrowth, $property->increment_interval);

                if ($nextDrop->equalTo($lastGrowth)) {
                    break;
                }
            }

            if ($cyclesProcessed > 0) {
                User::where('id', $user->id)->update([
                    'roi'         => \DB::raw("roi + {$totalIncrement}"),
                    'account_bal' => \DB::raw("account_bal + {$totalIncrement}"),
                ]);

                RealEstateInvestment::where('id', $inv->id)->update([
                    'last_growth'   => $lastGrowth,
                    'profit_earned' => $currentProfitEarned,
                ]);

                NotificationService::notifyUser(
                    $user,
                    'investment',
                    'Real Estate ROI Credited',
                    'You earned $' . number_format($totalIncrement, 2) . ' ROI from ' . $property->name . '.',
                    url('dashboard/my-real-estate')
                );
            }

            if ($now->greaterThan($inv->expire_date)) {
                if ($settings->return_capital) {
                    User::where('id', $user->id)->update([
                        'account_bal' => \DB::raw("account_bal + {$inv->amount}"),
                    ]);

                    Tp_Transaction::create([
                        'user'   => $user->id,
                        'plan'   => $property->name,
                        'amount' => $inv->amount,
                        'type'   => 'Real Estate Capital Returned',
                    ]);
                }

                RealEstateInvestment::where('id', $inv->id)->update([
                    'status' => 'expired',
                ]);

                NotificationService::notifyUser(
                    $user,
                    'investment',
                    'Real Estate Investment Matured',
                    'Your investment in ' . $property->name . ' has matured.',
                    url('dashboard/my-real-estate')
                );
            }
        }
    }
}