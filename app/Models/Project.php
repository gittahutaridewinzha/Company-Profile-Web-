<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $table = 'project';

    protected $fillable = ['customer_id', 'jenis_hunian_id', 'provinsi_id', 'kota_id'];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }

    public function kota()
    {
        return $this->belongsTo(Kota::class, 'kota_id');
    }

    public function jenishunian()
    {
        return $this->belongsTo(JenisHunian::class, 'jenis_hunian_id');
    }

    public function ruangans()
    {
        return $this->belongsToMany(Ruangan::class, 'project_rooms')->withPivot('jumlah')->withTimestamps();
    }

    // Revisi terakhir (jika ada model Revisi)
    public function revisiTerakhir()
    {
        return $this->hasOne(Revisi::class)->latestOfMany();
    }

    // Semua revisi (opsional)
    public function revisis()
    {
        return $this->hasMany(Revisi::class);
    }

    // Komunikasi/chat (misal ada model Chat)
    public function chats()
    {
        return $this->hasMany(Chat::class);
    }

    public function timeline()
    {
        return $this->belongsTo(Timeline::class, 'timelines_id');
    }

    // Dokumen Referensi (misal ada model Dokumen)
    public function dokumen()
    {
        return $this->hasMany(Dokumen::class);
    }

    public function timelinesProjects()
    {
        return $this->hasMany(TimelinesProject::class, 'project_id');
    }

    public function fileReferensi()
    {
        return $this->hasMany(FileReferensi::class, 'project_id');
    }

}
