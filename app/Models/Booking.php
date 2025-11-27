<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'provider_service_id', 'booking_date', 'status', 'notes'];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function providerService()
    {
        return $this->belongsTo(ProviderService::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}