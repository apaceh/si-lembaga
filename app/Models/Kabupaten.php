<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kabupaten extends Model
{

  use SoftDeletes;

  protected $table = "kabupaten";

  protected $fillable = [
    'provinsi_id',
    'nama_kabupaten',
  ];

  protected $hidden = [
    'created_at',
    'updated_at',
    'deleted_at',
  ];
}
