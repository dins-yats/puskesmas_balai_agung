<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Cluster extends Model {
    protected $fillable = ['name', 'code', 'description'];
    public function divisions() { return $this->hasMany(Division::class); }
}
