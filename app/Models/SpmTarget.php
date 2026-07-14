<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SpmTarget extends Model {
    protected $fillable = ['division_id','year','monthly_target','yearly_target','description'];
    public function division() { return $this->belongsTo(Division::class); }
}
