<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class File extends Model {
    protected $fillable = ['division_id','folder_id','user_id','original_name','stored_name','file_path','file_type','file_size','description'];

    public function division() { return $this->belongsTo(Division::class); }
    public function folder()   { return $this->belongsTo(FileFolder::class, 'folder_id'); }
    public function user()     { return $this->belongsTo(User::class); }

    public function getFileSizeFormattedAttribute(): string {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576)    return number_format($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)       return number_format($bytes / 1024, 2) . ' KB';
        return $bytes . ' bytes';
    }
}
