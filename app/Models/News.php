<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class News extends Model {
    protected $fillable = ['user_id','title','slug','content','image','is_published','published_at'];
    protected $casts    = ['is_published' => 'boolean', 'published_at' => 'datetime'];
    public function user() { return $this->belongsTo(User::class); }
}
