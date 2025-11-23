<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'referral_code',
        'sponsor_id',
        'wallet_balance',
        'bank_name',
        'bank_account',
        'bank_holder',
        'phone',
        'nik',
        'avatar',
        'points',
        'profile_completed',
        'is_admin'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'wallet_balance' => 'decimal:2',
        'points' => 'integer',
        'profile_completed' => 'boolean',
        'is_admin' => 'boolean'
    ];

    // Relationship Sponsor (Upline)
    public function sponsor()
    {
        return $this->belongsTo(User::class, 'sponsor_id');
    }

    // Relationship Downline
    public function downlines()
    {
        return $this->hasMany(User::class, 'sponsor_id');
    }

    // Orders
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Commissions
    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }

    // Withdrawals
    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    // Referral link generator
    public function getReferralLinkAttribute()
    {
        return url('/register?sponsor=' . $this->referral_code);
    }

    // Check role admin
    public function isAdmin()
    {
        return $this->is_admin === true;
    }
}
