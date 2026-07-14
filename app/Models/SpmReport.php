<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SpmReport extends Model {
    protected $fillable = ['division_id','user_id','year','month','total_patients','is_verified','notes'];
    protected $casts    = ['is_verified' => 'boolean'];
    public function division() { return $this->belongsTo(Division::class); }
    public function user()     { return $this->belongsTo(User::class); }
}
