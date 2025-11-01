<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LembagaAnggota extends Model
{

  use SoftDeletes;

  protected $table = "lembaga_anggota";

  protected $fillable = [
    'lembaga_id',
    'nama_anggota',
    'jabatan',
  ];

  protected $hidden = [
    'created_at',
    'updated_at',
    'deleted_at',
  ];
}
