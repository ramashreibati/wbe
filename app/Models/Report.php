<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    protected $fillable = ['admin_id', 'report_type', 'content'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}