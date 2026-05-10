<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = [
        'name',
        'phone',
        'country',
        'city',
        'subscription_type',
        'address',
        'governorate',
        'phone2',
        'landline_number',
        'email',
        'book_number',
        'delegate',
        'classification1',
        'classification2',
        'classification3',
        'status',
        'client_color',
        'report_color',
        'fingerprint',
        'code',
    ];
    public function problem()
    {
        return $this->hasMany(Problem::class,'client_id');
    }
}
