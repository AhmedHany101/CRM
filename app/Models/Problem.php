<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Problem extends Model
{
    use HasFactory;
    public function client()
    {
        return $this->belongsTo(Client::class,'client_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    public function statues()
    {
        return $this->hasMany(ProblemStatus::class,'problem_id');
    }
    public function statement()
    {
        return $this->belongsTo(ProblemStatement::class,'statement_id');
    }
}
