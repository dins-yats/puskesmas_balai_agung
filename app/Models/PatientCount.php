<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PatientCount extends Model {
    protected $fillable = ['division_id','user_id','date','count','notes'];
    protected $casts    = ['date' => 'date'];
    public function division() { return $this->belongsTo(Division::class); }
    public function user()     { return $this->belongsTo(User::class); }
}
