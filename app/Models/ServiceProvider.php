<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceProvider extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'bio', 'experience_years', 'rating_avg', 'location'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function providerServices()
    {
        return $this->hasMany(ProviderService::class);
    }
}