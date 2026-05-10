<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProblemStatus extends Model
{
    use HasFactory;
    public function user()
    {
        return $this->belongsTo(User::class,'close_user_id');
    }
    public function problem()
    {
        return $this->belongsTo(Problem::class,'problem_id');
    }
}