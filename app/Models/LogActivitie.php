<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogActivitie extends Model
{
    use HasFactory;
    protected $fillable = [
        'entity_type',
        'entity_id',
        'user_id',
        'activity_type',
        'data_before',
        'data_after',
        'edit_reason'
    ];
    public function user()
    {
        return $this->belongsTo(User::class ,'user_id');
    }
}
