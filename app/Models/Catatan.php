<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    protected $table = 'catatan';

    protected $fillable = ['judul', 'isi', 'user_id', 'tanggapan'];

    public function user()
        {
            return $this->belongsTo(User::class);
        }
    
    protected function casts(): array
    {
        return [
            'disetujui_pada' => 'datetime',
        ];
    }
}