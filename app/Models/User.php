<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',     // customer, provider, admin
        'address',
    ];

    // علاقة الزبون مع الحجوزات
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'customer_id');
    }

    // علاقة الزبون أو المزود مع الإشعارات
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // علاقة المستخدم إذا كان مزود خدمة
    public function serviceProvider()
    {
        return $this->hasOne(ServiceProvider::class);
    }

    // علاقة المستخدم إذا كان مشرف
    public function admin()
    {
        return $this->hasOne(Admin::class);
    }
}