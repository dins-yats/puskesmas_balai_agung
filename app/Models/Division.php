<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Division extends Model {
    protected $fillable = ['cluster_id', 'name', 'code', 'description'];
    public function cluster()       { return $this->belongsTo(Cluster::class); }
    public function users()         { return $this->hasMany(User::class); }
    public function spmReports()    { return $this->hasMany(SpmReport::class); }
    public function spmTargets()    { return $this->hasMany(SpmTarget::class); }
    public function patientCounts() { return $this->hasMany(PatientCount::class); }
    public function files()         { return $this->hasMany(File::class); }
    public function folders()       { return $this->hasMany(FileFolder::class); }
}
