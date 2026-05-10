<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    use HasFactory;
    protected $fillable=[
        'name','phone1','phone2','phone3','address1','address2','address3','email','city','country','birth','age',
        'job_title','job_date','gender','marital_status','no_children','qualification','specialization_id','user_id','barcode','qr_code','updated_at','created_at'
    ];
  
    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    public function specialization()
    {
        return $this->belongsTo(Specialization::class,'specialization_id');
    }
    public function files()
    {
        return $this->hasMany(EmployeeFile::class,'employee_id');
    }
    public function salary()
    {
        return $this->hasOne(Salary::class,'employee_id');
    }
}
