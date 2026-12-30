<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Settings;
use App\Models\SettingsCont;
use App\Models\Wdmethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

/**
 * Legacy settings endpoints kept for backwards compatibility.
 *
 * The current admin UI saves most of these values through
 * Settings\AppSettingsController and Settings\PaymentController, but older
 * links/bookmarks still target the routes handled here.
 */
class SettingsController extends Controller
{
    /**
     * Update the main website settings from whichever supported fields were posted.
     */
    public function updatesettings(Request $request)
    {
        $settings = Settings::find(1);

        if (!$settings) {
            return redirect()->back()->with('error', 'Website settings record was not found.');
        }

        $allowed = [
            'site_name', 'description', 'currency', 's_currency', 'keywords',
            'site_title', 'site_address', 'contact_email', 'timezone',
            'mail_server', 'emailfrom', 'emailfromname', 'smtp_host',
            'smtp_port', 'smtp_encrypt', 'smtp_user', 'smtp_password',
            'referral_commission', 'signup_bonus', 'deposit_bonus',
            'withdrawal_option', 'deposit_option', 'auto_merchant_option',
            'enable_annoc', 'welcome_message', 'redirect_url',
            'enable_kyc', 'enable_kyc_registration', 'enable_2fa',
            'enable_with', 'enable_verification', 'enable_social_login',
            'monthlyfee', 'quarterlyfee', 'yearlyfee', 'whatsapp',
            'trade_message', 'captcha', 'capt_secret', 'capt_sitekey',
            'merchant_key', 'gasfee', 'min_balance', 'min_return',
        ];

        $updates = [];
        foreach ($allowed as $field) {
            if ($request->exists($field)) {
                $updates[$field] = $request->input($field);
            }
        }

        if (!empty($updates)) {
            $settings->update($updates);
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }

    /**
     * Toggle/update a crypto asset flag (legacy endpoint).
     */
    public function updateasset(Request $request)
    {
        $asset = $request->input('asset', $request->input('key', $request->input('name')));
        $status = $request->input('status');

        if ($asset && in_array($status, ['enabled', 'disabled'], true)) {
            $column = strtolower((string) $asset);
            $allowed = ['btc', 'eth', 'ltc', 'link', 'bnb', 'aave', 'usdt', 'bch', 'xlm', 'xrp', 'ada'];

            if (in_array($column, $allowed, true) && Schema::hasColumn('settings_conts', $column)) {
                SettingsCont::where('id', 1)->update([$column => $status]);
                return redirect()->back()->with('success', 'Asset status updated.');
            }
        }

        return redirect()->back()->with('success', 'Asset settings saved.');
    }

    /**
     * Update market settings (legacy endpoint).
     */
    public function updatemarket(Request $request)
    {
        $updates = [];
        foreach (['currency_rate', 'local_currency', 'base_currency'] as $field) {
            if ($request->exists($field)) {
                $updates[$field] = $request->input($field);
            }
        }

        if (!empty($updates) && Schema::hasTable('settings_conts')) {
            SettingsCont::where('id', 1)->update($updates);
        }

        return redirect()->back()->with('success', 'Market settings updated.');
    }

    /**
     * Update platform fee settings (legacy endpoint).
     */
    public function updatefee(Request $request)
    {
        $updates = [];
        foreach (['fee', 'conversion_fee', 'gas_fee', 'minamt'] as $field) {
            if ($request->exists($field)) {
                $updates[$field] = $request->input($field);
            }
        }

        if (!empty($updates) && Schema::hasTable('settings_conts')) {
            SettingsCont::where('id', 1)->update($updates);
        }

        return redirect()->back()->with('success', 'Fee settings updated.');
    }

    /**
     * Delete a withdrawal/deposit payment method by id.
     */
    public function deletewdmethod($id)
    {
        $method = Wdmethod::find($id);

        if (!$method) {
            return redirect()->back()->with('message', 'Payment method not found.');
        }

        $method->delete();

        return redirect()->back()->with('success', 'Payment method deleted successfully.');
    }
}
