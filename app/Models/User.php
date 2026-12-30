<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use App\Models\Settings;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * Send the email verification notification.
     *
     * @return void
     */

    public function sendEmailVerificationNotification()
    {
        $settings = Settings::where('id', 1)->first();

        if ($settings->enable_verification == 'true') {
            $this->notify(new VerifyEmail);
        }
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'l_name', 'email', 'phone', 'country', 'password',
         'ref_by', 'status','taxamount ','username',
         'email_verified_at','gender', 'account', 'currency_code',
         'dashboard_banner_message', 'dashboard_banner_type', 'dashboard_banner_enabled',
         'trading_progress_enabled', 'trading_progress_score',
    ];



    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',

    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'account' => 'array', // Automatically convert JSON to array when retrieving
        'signal_strength_enabled' => 'boolean',
        'dashboard_banner_enabled' => 'boolean',
        'trading_progress_enabled' => 'boolean',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profile_photo_url',
    ];


    public function dp()
    {
        return $this->hasMany(Deposit::class, 'user');
    }

    public function wd()
    {
        return $this->hasMany(Withdrawal::class, 'user');
    }

    public function signalSubscriptions()
    {
        return $this->hasMany(SignalSubscription::class);
    }
    public function copyTrades()
    {
        return $this->hasMany(CopyTrade::class);
    }


    public function isCopyingExpert($expertId)
{
    return $this->copiedExperts()->where('expert_id', $expertId)->exists();
}

public function trades()
{
    return $this->hasMany(Trade::class);
}
public function copiedExperts()
{
    return $this->hasMany(Copy::class);
}

    public function copyPositions()
    {
        return $this->hasMany(CopyPosition::class);
    }

    public function activeCopyPositions()
    {
        return $this->hasMany(CopyPosition::class)->where('status', 'active');
    }

    public function tuser()
    {
        return $this->belongsTo(Admin::class, 'assign_to');
    }

    public function dplan()
    {
        return $this->belongsTo(Plans::class, 'plan');
    }

    public function plans()
    {
        return $this->hasMany(User_plans::class, 'user', 'id');
    }

    public static function search($search): \Illuminate\Database\Eloquent\Builder
    {
        return empty($search) ? static::query()
            : static::query()->where('id', 'like', '%' . $search . '%')
            ->orWhere('name', 'like', '%' . $search . '%')
            ->orWhere('username', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%');
    }

    /**
     * Get the available (unfrozen) account balance.
     */
    public function getAvailableBalAttribute(): float
    {
        return round($this->account_bal - $this->frozen_bal, 2);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function preIpoHoldings()
    {
        return $this->hasMany(PreIpoHolding::class);
    }

    public function wallets()
    {
        return $this->hasMany(Wallets::class, 'user');
    }

    public function canConnectMoreWallets()
    {
        return $this->wallets()->count() < 10;
    }

    public function botSubscriptions()
    {
        return $this->hasMany(BotSubscription::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class)->withTimestamps();
    }

    /**
     * Get the user's currency symbol (decoded HTML entity).
     */
    public function getCurrencySymbolAttribute(): string
    {
        return ExchangeRate::getSymbol($this->currency_code ?? 'USD');
    }

    /**
     * Convert a USD amount to the user's preferred currency.
     */
    public function convertToUserCurrency(?float $usdAmount): float
    {
        $rate = ExchangeRate::getRate($this->currency_code ?? 'USD');
        return round(($usdAmount ?? 0) * $rate, 2);
    }

    /**
     * Convert a user-currency amount back to USD.
     */
    public function convertToUsd(?float $userAmount): float
    {
        $rate = ExchangeRate::getRate($this->currency_code ?? 'USD');
        $userAmount = $userAmount ?? 0;
        if ($rate <= 0) {
            return $userAmount;
        }
        return round($userAmount / $rate, 2);
    }

    public function cryptoBalances()
    {
        return $this->hasMany(UserCryptoBalance::class);
    }

    /**
     * Tables and FK columns referencing this user. Each is checked for
     * existence at runtime so optional modules don't break the cascade.
     *
     * @var array<int, array{table:string, column:string}>
     */
    protected static $userOwnedTables = [
        ['table' => 'deposits',                  'column' => 'user'],
        ['table' => 'withdrawals',               'column' => 'user'],
        ['table' => 'user_plans',                'column' => 'user'],
        ['table' => 'tp__transactions',          'column' => 'user'],
        ['table' => 'upgrades',                  'column' => 'user'],
        ['table' => 'userlogs',                  'column' => 'user'],
        ['table' => 'wallets',                   'column' => 'user'],
        ['table' => 'agents',                    'column' => 'agent'],
        ['table' => 'mt4_details',               'column' => 'client_id'],
        ['table' => 'kycs',                      'column' => 'user_id'],
        ['table' => 'bids',                      'column' => 'user_id'],
        ['table' => 'loans',                     'column' => 'user_id'],
        ['table' => 'loan_repayment_schedules',  'column' => 'user_id'],
        ['table' => 'nfts',                      'column' => 'user_id'],
        ['table' => 'nft_likes',                 'column' => 'user_id'],
        ['table' => 'nft_transfers',             'column' => 'from_user_id'],
        ['table' => 'nft_transfers',             'column' => 'to_user_id'],
        ['table' => 'trades',                    'column' => 'user_id'],
        ['table' => 'signal_subscriptions',      'column' => 'user_id'],
        ['table' => 'user_signal_subscriptions', 'column' => 'user_id'],
        ['table' => 'bot_subscriptions',         'column' => 'user_id'],
        ['table' => 'bot_simulated_trades',      'column' => 'user_id'],
        ['table' => 'copy_trades',               'column' => 'user_id'],
        ['table' => 'copy_positions',            'column' => 'user_id'],
        ['table' => 'copy_simulated_trades',     'column' => 'user_id'],
        ['table' => 'copies',                    'column' => 'user_id'],
        ['table' => 'mining_subscriptions',      'column' => 'user_id'],
        ['table' => 'pre_ipo_holdings',          'column' => 'user_id'],
        ['table' => 'real_estate_investments',   'column' => 'user_id'],
        ['table' => 'stock_positions',           'column' => 'user_id'],
        ['table' => 'stock_trades',              'column' => 'user_id'],
        ['table' => 'card_transactions',         'column' => 'user_id'],
        ['table' => 'cards',                     'column' => 'user_id'],
        ['table' => 'crypto_accounts',           'column' => 'user_id'],
        ['table' => 'crypto_records',            'column' => 'user_id'],
        ['table' => 'user_crypto_balances',      'column' => 'user_id'],
        ['table' => 'bnc_transactions',          'column' => 'user_id'],
        ['table' => 'cp_transactions',           'column' => 'user_id'],
        ['table' => 'support_messages',          'column' => 'user_id'],
        ['table' => 'support_tickets',           'column' => 'user_id'],
        ['table' => 'ipaddresses',               'column' => 'user_id'],
        ['table' => 'user_traders',              'column' => 'user_id'],
        ['table' => 'activities',                'column' => 'user_id'],
        ['table' => 'course_user',               'column' => 'user_id'],
        ['table' => 'testimonies',               'column' => 'user_id'],
        ['table' => 'notifications',             'column' => 'user_id'],
        ['table' => 'sessions',                  'column' => 'user_id'],
        ['table' => 'autologin_tokens',          'column' => 'user_id'],
    ];

    /**
     * Delete a user along with every record they own across the system.
     * Wraps the cleanup in a single DB transaction.
     *
     * @param  int   $userId
     * @param  array $excludeIds  Ids that must never be deleted (e.g. master admin).
     * @return bool  True if deleted; false if excluded or not found.
     */
    public static function deleteWithRecords($userId, array $excludeIds = [])
    {
        $userId = (int) $userId;

        if (in_array($userId, $excludeIds, true)) {
            return false;
        }

        if (! static::find($userId)) {
            return false;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($userId) {
            foreach (self::$userOwnedTables as $ref) {
                if (\Illuminate\Support\Facades\Schema::hasTable($ref['table'])
                    && \Illuminate\Support\Facades\Schema::hasColumn($ref['table'], $ref['column'])) {
                    \Illuminate\Support\Facades\DB::table($ref['table'])
                        ->where($ref['column'], $userId)
                        ->delete();
                }
            }

            // Polymorphic notifications (notifiable_type/notifiable_id pattern)
            if (\Illuminate\Support\Facades\Schema::hasTable('notifications')
                && \Illuminate\Support\Facades\Schema::hasColumn('notifications', 'notifiable_id')
                && \Illuminate\Support\Facades\Schema::hasColumn('notifications', 'notifiable_type')) {
                \Illuminate\Support\Facades\DB::table('notifications')
                    ->where('notifiable_id', $userId)
                    ->where('notifiable_type', static::class)
                    ->delete();
            }

            static::where('id', $userId)->delete();
        });

        return true;
    }
}
