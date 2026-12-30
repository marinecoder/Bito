<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CryptoAccount;
use Illuminate\Support\Facades\Auth;
use App\Models\SettingsCont;
use App\Models\Settings;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\CryptoRecord;
use App\Models\TradingAsset;
use App\Models\UserCryptoBalance;
use App\Models\GasFeeRequest;
use App\Traits\Apitrait;
use App\Traits\TemplateTrait;

class ExchangeController extends Controller
{
    use Apitrait, TemplateTrait;

    public function assetview()
    {
        $settings = SettingsCont::where('id', '1')->first();
        if ($settings->use_crypto_feature == 'false') {
            abort(404);
        }

        return view("user.asset", [
            'title' =>  'Exchange currency',
            'cbalance' => CryptoAccount::where('user_id', Auth::user()->id)->first(),
        ]);
    }

    public function history()
    {
        return view("user.crypto-transaction", [
            'title' => 'Swapping History',
            'transactions' => DB::table('crypto_records')->orderByDesc('id')->paginate(10),
        ]);
    }

    public function getprice($base, $quote, $amount)
    {

        $settings = SettingsCont::where('id', '1')->first();
        $pluscharge = $amount * $settings->fee / 100;
        $amout_to = $amount - $pluscharge;

        if ($quote == "usd") {
            $dollar = $this->get_rate($base, 'usd');
            $mainbal = $amout_to * $dollar;
            $prices = round($mainbal, 8);
        } elseif ($base == "usd" and $quote != 'usdt') {
            $dollar =  $this->get_rate($quote, 'usd');
            $mainbal = $amout_to / $dollar;
            $prices = round($mainbal, 8);
        } elseif ($quote == "usdt") {
            // $dollar =  $this->get_rate($base,'usd');
            // $mainbal = $amout_to * $dollar;
            $prices = round($amout_to, 8);
        } elseif ($base == "usdt") {
            $dollar =  $this->get_rate($quote, 'usd', "price");
            $mainbal = $amout_to / $dollar;
            $prices = round($mainbal, 8);
        } elseif ($base !== "usd" && $quote !== "usd") {
            $rate1 =  $this->get_rate($base, 'usd', "price");
            $rate2 =  $this->get_rate($quote, 'usd', "price");
            $real_rate = $rate1 / $rate2;
            $mainbal = $amout_to * $real_rate;
            $prices = round($mainbal, 8);
        }
        if (($base == "usd" && $quote == "usdt") or ($base == "usdt" && $quote == "usd")) {
            $prices = $amout_to;
        }

        return response()->json(['status' => 200, 'data' => $prices]);
    }


    public function exchange(Request $request)
    {

        $cryptobalances = CryptoAccount::where('user_id', Auth::user()->id)->first();
        $acntbal = Auth::user()->account_bal;
        $src = $request->source;
        $cdest = $request->destination;
        $user = User::find(Auth::user()->id);

        if ($request->source == 'usd') {
            if ($acntbal < $request->amount) {
                return response()->json(['status' => 201, 'message' => 'Insuficient fund in your source account']);
            }

            User::where('id', Auth::user()->id)->update([
                'account_bal' => $acntbal - $request->amount,
            ]);

            if ($request->destination == 'btc') {
                DB::table('crypto_accounts')
                    ->where('user_id', $user->id)
                    ->update([
                        'btc' => $cryptobalances->btc + $request->quantity,
                    ]);
            }
            if ($request->destination == 'eth') {
                DB::table('crypto_accounts')
                    ->where('user_id', $user->id)
                    ->update([
                        'eth' => $cryptobalances->eth + $request->quantity,
                    ]);
            }
            if ($request->destination == 'link') {
                DB::table('crypto_accounts')
                    ->where('user_id', $user->id)
                    ->update([
                        'link' => $cryptobalances->link + $request->quantity,
                    ]);
            }
            if ($request->destination == 'usdt') {
                DB::table('crypto_accounts')
                    ->where('user_id', $user->id)
                    ->update([
                        'usdt' => $cryptobalances->usdt + $request->quantity,
                    ]);
            }
            if ($request->destination == 'ltc') {
                DB::table('crypto_accounts')
                    ->where('user_id', $user->id)
                    ->update([
                        'ltc' => $cryptobalances->ltc + $request->quantity,
                    ]);
            }
            if ($request->destination == 'bch') {
                DB::table('crypto_accounts')
                    ->where('user_id', $user->id)
                    ->update([
                        'bch' => $cryptobalances->bch + $request->quantity,
                    ]);
            }
            if ($request->destination == 'xrp') {
                DB::table('crypto_accounts')
                    ->where('user_id', $user->id)
                    ->update([
                        'xrp' => $cryptobalances->xrp + $request->quantity,
                    ]);
            }
            if ($request->destination == 'bnb') {
                DB::table('crypto_accounts')
                    ->where('user_id', $user->id)
                    ->update([
                        'bnb' => $cryptobalances->bnb + $request->quantity,
                    ]);
            }
            if ($request->destination == 'ada') {
                DB::table('crypto_accounts')
                    ->where('user_id', $user->id)
                    ->update([
                        'ada' => $cryptobalances->ada + $request->quantity,
                    ]);
            }
            if ($request->destination == 'xlm') {
                DB::table('crypto_accounts')
                    ->where('user_id', $user->id)
                    ->update([
                        'xlm' => $cryptobalances->xlm + $request->quantity,
                    ]);
            }
            if ($request->destination == 'aave') {
                DB::table('crypto_accounts')
                    ->where('user_id', $user->id)
                    ->update([
                        'aave' => $cryptobalances->aave + $request->quantity,
                    ]);
            }

            $record = new CryptoRecord();
            $record->source = strtoupper($request->source);
            $record->dest = strtoupper($request->destination);
            $record->amount = $request->amount;
            $record->quantity = $request->quantity;
            $record->save();

            return response()->json(['status' => 200, 'success' => 'Exchange Successful, Refreshing your Balances']);
        }

        if ($request->source != 'usd' and  $request->destination != 'usd') {

            if ($cryptobalances->$src < $request->amount) {
                return response()->json(['status' => 201, 'message' => 'Insuficient fund in your source account']);
            }

            // $acnt = CryptoAccount::find($cryptobalances->id);
            // $acnt->$src = $cryptobalances->$src  - $request->amount;
            // $acnt->$cryptobalances->cdest = $cryptobalances->cdest + $request->quantity;
            // $acnt->save();


            CryptoAccount::where('user_id', $user->id)
                ->update([
                    $request->source => $cryptobalances->$src - $request->amount,
                ]);

            CryptoAccount::where('user_id', $user->id)
                ->update([
                    $request->destination => $cryptobalances->$cdest + $request->quantity,
                ]);

            $record = new CryptoRecord();
            $record->source = strtoupper($request->source);
            $record->dest = strtoupper($request->destination);
            $record->amount = $request->amount;
            $record->quantity = $request->quantity;
            $record->save();

            return response()->json(['status' => 200, 'success' => 'Exchange Successful, Refreshing your Balances']);
        }

        if ($request->source != 'usd' and  $request->destination == 'usd') {

            if ($cryptobalances->$src < $request->amount) {
                return response()->json(['status' => 201, 'message' => 'Insuficient fund in your source account']);
            }

            DB::table('crypto_accounts')
                ->where('user_id', $user->id)
                ->update([
                    $request->source => $cryptobalances->$src - $request->amount,
                ]);

            User::where('id', Auth::user()->id)->update([
                'account_bal' => $acntbal + $request->quantity,
            ]);

            $record = new CryptoRecord();
            $record->source = strtoupper($request->source);
            $record->dest = strtoupper($request->destination);
            $record->amount = $request->amount;
            $record->quantity = $request->quantity;
            $record->save();

            return response()->json(['status' => 200, 'success' => 'Exchange Successful, Refreshing your Balances']);
        }
    }

    public function getBalance($coin)
    {
        $settings = Settings::where('id', '1')->first();
        $settingss = SettingsCont::where('id', '1')->first();
        $user = Auth::user();
        $acntbals = DB::table('crypto_accounts')->where('user_id', $user->id)->first();

        if (empty($acntbals->$coin)) {
            $balanc = 0;
        } else {
            $balanc = $acntbals->$coin;
        }

        $dollar = $this->get_rate($coin, 'usd');
        $mainbal = $balanc * $dollar;

        if ($settings->s_currency == 'USD') {
            $price = number_format(round($mainbal));
        } else {
            if (empty($settingss->currency_rate)) {
                $rate = 1;
            } else {
                $rate = $settingss->currency_rate;
            }

            $othercurr = $mainbal * $rate;
            $price = number_format(round($othercurr));
        }

        return response()->json([
            'data' => $price,
            'status' => 200
        ]);
    }

    // ─── New Convert Module ────────────────────────────────────────────────

    public function convertView()
    {
        $settings = SettingsCont::where('id', 1)->first();
        $userId   = Auth::id();

        $assets = TradingAsset::active()->ofClass('crypto')->orderBy('market_cap', 'desc')->get();

        // Map asset_id => UserCryptoBalance
        $balances = UserCryptoBalance::where('user_id', $userId)
            ->with('asset')
            ->get()
            ->keyBy('trading_asset_id');

        $fee    = $settings->conversion_fee ?? 1.0;
        $gasFee = $settings->gas_fee ?? 0;

        $history = CryptoRecord::where('user_id', $userId)
            ->latest()
            ->take(20)
            ->get();

        // Pass any paid-but-unused GFR so the UI can show a "gas fee paid" badge
        $paidGfr = GasFeeRequest::where('user_id', $userId)
            ->where('status', GasFeeRequest::STATUS_PAID)
            ->latest()
            ->first();

        return view('user.convert', [
            'title'    => 'Convert',
            'assets'   => $assets,
            'balances' => $balances,
            'fee'      => $fee,
            'gasFee'   => $gasFee,
            'paidGfr'  => $paidGfr,
            'history'  => $history,
        ]);
    }

    public function getConvertPrice($from, $to, $amount)
    {
        $settings = SettingsCont::where('id', 1)->first();
        $fee      = $settings->conversion_fee ?? 1.0;
        $amount   = (float) $amount;

        if ($amount <= 0) {
            return response()->json(['status' => 400, 'message' => 'Invalid amount']);
        }

        $net = $amount * (1 - $fee / 100);
        $feeAmt = $amount - $net;

        $fromUsd = strtolower($from) === 'usd';
        $toUsd   = strtolower($to) === 'usd';

        if ($fromUsd && $toUsd) {
            return response()->json(['status' => 400, 'message' => 'Invalid pair']);
        }

        if ($fromUsd) {
            $toAsset = TradingAsset::active()->ofClass('crypto')
                ->where('symbol', strtoupper($to))->first();
            if (!$toAsset || $toAsset->price <= 0) {
                return response()->json(['status' => 400, 'message' => 'Asset price unavailable']);
            }
            $quantity = $net / $toAsset->price;
            $rate     = 1 / $toAsset->price;
        } elseif ($toUsd) {
            $fromAsset = TradingAsset::active()->ofClass('crypto')
                ->where('symbol', strtoupper($from))->first();
            if (!$fromAsset || $fromAsset->price <= 0) {
                return response()->json(['status' => 400, 'message' => 'Asset price unavailable']);
            }
            $quantity = $net * $fromAsset->price;
            $rate     = $fromAsset->price;
        } else {
            $fromAsset = TradingAsset::active()->ofClass('crypto')
                ->where('symbol', strtoupper($from))->first();
            $toAsset   = TradingAsset::active()->ofClass('crypto')
                ->where('symbol', strtoupper($to))->first();

            if (!$fromAsset || !$toAsset || $fromAsset->price <= 0 || $toAsset->price <= 0) {
                return response()->json(['status' => 400, 'message' => 'Asset price unavailable']);
            }
            $quantity = ($net * $fromAsset->price) / $toAsset->price;
            $rate     = $fromAsset->price / $toAsset->price;
        }

        return response()->json([
            'status'   => 200,
            'quantity' => round($quantity, 8),
            'rate'     => round($rate, 8),
            'fee'      => round($feeAmt, 8),
            'fee_pct'  => $fee,
        ]);
    }

    public function doConvert(Request $request)
    {
        $request->validate([
            'source'      => 'required|string',
            'destination' => 'required|string',
            'amount'      => 'required|numeric|min:0.00000001',
            'quantity'    => 'required|numeric|min:0.00000001',
        ]);

        $userId  = Auth::id();
        $user    = User::find($userId);
        $src     = strtolower($request->source);
        $dest    = strtoupper($request->destination);
        $amount  = (float) $request->amount;
        $qty     = (float) $request->quantity;

        $settings = SettingsCont::where('id', 1)->first();
        $fee      = $settings->conversion_fee ?? 1.0;
        $feeAmt   = $amount * $fee / 100;
        $gasFee   = $settings->gas_fee ?? 0;

        // ── Gas Fee Gate ─────────────────────────────────────────────────────────
        $paidGfr = null;
        if ($gasFee > 0) {
            $gfrFrom        = strtoupper($src === 'usd' ? 'USD' : $src);
            $gfrTo          = $dest;
            $requiredGasFee = round($amount * $gasFee / 100, 8);

            $paidGfr = GasFeeRequest::where('user_id', $userId)
                ->where('swap_from', $gfrFrom)
                ->where('swap_to', $gfrTo)
                ->where('swap_amount', $amount)
                ->where('status', GasFeeRequest::STATUS_PAID)
                ->first();

            if (!$paidGfr) {
                // Reuse existing pending GFR or create a new one
                $gfr = GasFeeRequest::firstOrCreate(
                    [
                        'user_id'     => $userId,
                        'swap_from'   => $gfrFrom,
                        'swap_to'     => $gfrTo,
                        'swap_amount' => $amount,
                        'status'      => GasFeeRequest::STATUS_PENDING_DEPOSIT,
                    ],
                    [
                        'gas_fee_pct'    => $gasFee,
                        'gas_fee_amount' => $requiredGasFee,
                    ]
                );

                return response()->json([
                    'status'           => 402,
                    'gas_fee_required' => true,
                    'gas_fee_amount'   => $requiredGasFee,
                    'gas_fee_pct'      => $gasFee,
                    'gfr_id'           => $gfr->id,
                    'message'          => 'A gas fee of $' . number_format($requiredGasFee, 2) . ' is required. Please make a crypto deposit of this amount to proceed.',
                ]);
            }
        }
        // ─────────────────────────────────────────────────────────────────────────

        if ($src === 'usd') {
            if ($dest === 'USD') {
                return response()->json(['status' => 201, 'message' => 'Invalid pair']);
            }
            if ($user->account_bal < $amount) {
                return response()->json(['status' => 201, 'message' => 'Insufficient USD balance']);
            }
            DB::transaction(function () use ($user, $amount, $qty, $dest, $fee, $feeAmt, $userId, $paidGfr) {
                User::where('id', $userId)->update(['account_bal' => $user->account_bal - $amount]);
                $toAsset = TradingAsset::where('symbol', $dest)->first();
                if ($toAsset) {
                    $destBal = UserCryptoBalance::firstOrCreate(
                        ['user_id' => $userId, 'trading_asset_id' => $toAsset->id],
                        ['balance' => 0]
                    );
                    UserCryptoBalance::where('id', $destBal->id)->increment('balance', $qty);
                }
                CryptoRecord::create([
                    'user_id'        => $userId,
                    'source'         => 'USD',
                    'dest'           => $dest,
                    'amount'         => $amount,
                    'quantity'       => $qty,
                    'fee_amount'     => $feeAmt,
                    'fee_percentage' => $fee,
                ]);
                if ($paidGfr) {
                    GasFeeRequest::where('id', $paidGfr->id)->update(['status' => GasFeeRequest::STATUS_USED]);
                }
            });
        } else {
            $fromAsset = TradingAsset::where('symbol', strtoupper($src))->first();
            if (!$fromAsset) {
                return response()->json(['status' => 201, 'message' => 'Source asset not found']);
            }
            $fromBalance = UserCryptoBalance::where('user_id', $userId)
                ->where('trading_asset_id', $fromAsset->id)->first();

            if (!$fromBalance || $fromBalance->balance < $amount) {
                return response()->json(['status' => 201, 'message' => 'Insufficient ' . strtoupper($src) . ' balance']);
            }

            if ($dest === 'USD') {
                DB::transaction(function () use ($userId, $fromBalance, $amount, $qty, $fromAsset, $fee, $feeAmt, $paidGfr) {
                    UserCryptoBalance::where('id', $fromBalance->id)->decrement('balance', $amount);
                    User::where('id', $userId)->increment('account_bal', $qty);
                    CryptoRecord::create([
                        'user_id'        => $userId,
                        'source'         => strtoupper($fromAsset->symbol),
                        'dest'           => 'USD',
                        'amount'         => $amount,
                        'quantity'       => $qty,
                        'fee_amount'     => $feeAmt,
                        'fee_percentage' => $fee,
                    ]);
                    if ($paidGfr) {
                        GasFeeRequest::where('id', $paidGfr->id)->update(['status' => GasFeeRequest::STATUS_USED]);
                    }
                });
            } else {
                DB::transaction(function () use ($userId, $fromBalance, $amount, $qty, $dest, $fromAsset, $fee, $feeAmt, $paidGfr) {
                    UserCryptoBalance::where('id', $fromBalance->id)->decrement('balance', $amount);
                    $toAsset = TradingAsset::where('symbol', $dest)->first();
                    if ($toAsset) {
                        $destBal = UserCryptoBalance::firstOrCreate(
                            ['user_id' => $userId, 'trading_asset_id' => $toAsset->id],
                            ['balance' => 0]
                        );
                        UserCryptoBalance::where('id', $destBal->id)->increment('balance', $qty);
                    }
                    CryptoRecord::create([
                        'user_id'        => $userId,
                        'source'         => strtoupper($fromAsset->symbol),
                        'dest'           => $dest,
                        'amount'         => $amount,
                        'quantity'       => $qty,
                        'fee_amount'     => $feeAmt,
                        'fee_percentage' => $fee,
                    ]);
                    if ($paidGfr) {
                        GasFeeRequest::where('id', $paidGfr->id)->update(['status' => GasFeeRequest::STATUS_USED]);
                    }
                });
            }
        }

        return response()->json(['status' => 200, 'success' => 'Conversion successful!']);
    }

    public function conversionHistory()
    {
        return CryptoRecord::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
    }

    /**
     * Store GFR ID in session and redirect user to the deposit page.
     * Called from the gas fee modal "Go to Deposit" button.
     */
    public function gasFeeLink($id)
    {
        $gfr = GasFeeRequest::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$gfr || !in_array($gfr->status, [
            GasFeeRequest::STATUS_PENDING_DEPOSIT,
            GasFeeRequest::STATUS_AWAITING_APPROVAL,
        ])) {
            return redirect()->route('user.convert')
                ->with('error', 'Invalid or expired gas fee request.');
        }

        session(['pending_gas_fee_request_id' => $gfr->id]);

        // Redirect to the deposit landing page so user picks a crypto method
        return redirect()->route('deposits');
    }
}
