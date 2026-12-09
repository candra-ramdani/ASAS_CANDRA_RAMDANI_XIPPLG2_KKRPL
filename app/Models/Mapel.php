<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $table = 'tbl_mapel';

    protected $primaryKey = 'id_mapel';

    public $timestamps = false;

    protected $fillable = [
        'nama_mapel',
        'keterangan',
    ];

    public function guru()
    {
        return $this->hasMany(Guru::class, 'id_mapel', 'id_mapel');
    }
}