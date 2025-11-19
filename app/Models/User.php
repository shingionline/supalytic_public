<?php

namespace App\Models;

use Exception;
use App\Mail\LogEmail;
use App\Helpers\Helpers;
use App\Mail\SaleConfirmation;
use App\Mail\OrderConfirmation;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Mail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'surname',
        'email',
        'password',
        'account',
        'timezone',
        'business_name',
        'business_address',
        'business_building',
        'business_unit_number',
        'business_suburb',
        'business_city',
        'business_postal_code',
        'business_province',
        'business_country',
        'business_phone'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    const ORDER_PAYMENT        = 1;
    const PRODUCT_SALE         = 2;
    const AFFILIATE_INCOME     = 3;
    const SERVICE_FEE          = 4;
    const PRODUCT_RETURN       = 5;
    const PAYOUT               = 6;
    const PAYMENT_FROM_BALANCE = 7;
    const REFUND               = 8;

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function days_left()
    {
        $today   = date('Y-m-d');
        $created = date('Y-m-d', strtotime($this->created_at));
        return env('TRIAL_DAYS') - Helpers::daysBetween($created, $today);
    }

    public function sites_left()
    {
        $default_limit = 1;

        $subscription = Subscription::where('user_id', $this->id)->with('product')->first();

        $site_limit = (empty($subscription)) ? $default_limit : $subscription->product->sites;

        $sites = Site::where('user_id', $this->id)->count();

        return $site_limit - $sites;
    }

}
