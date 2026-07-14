<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FileFolder extends Model {
    protected $fillable = ['division_id','parent_id','name'];
    public function division() { return $this->belongsTo(Division::class); }
    public function parent()   { return $this->belongsTo(FileFolder::class, 'parent_id'); }
    public function children() { return $this->hasMany(FileFolder::class, 'parent_id'); }
    public function files()    { return $this->hasMany(File::class, 'folder_id'); }
}
