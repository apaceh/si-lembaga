<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Lembaga extends Model
{

  use SoftDeletes;

  protected $table = "lembaga";

  protected $fillable = [
    'kabupaten_id',
    'nama_lembaga',
    'tgl_sk_dikeluarkan',
    'penerbit_surat_pengesahan',
    'no_hp',
    'alamat',
    'status',
  ];

  protected $hidden = [
    'created_at',
    'updated_at',
    'deleted_at',
  ];

  public static function rekapLembagaByKabupaten()
  {
    return Kabupaten::leftJoin('lembaga', 'lembaga.kabupaten_id', '=', 'kabupaten.id')
      ->select(
        'kabupaten.nama_kabupaten',
        DB::raw('SUM(CASE WHEN lembaga.status = 1 THEN 1 ELSE 0 END) AS total_ormas'),
        DB::raw('SUM(CASE WHEN lembaga.status = 2 THEN 1 ELSE 0 END) AS total_lsm'),
        DB::raw('SUM(CASE WHEN lembaga.status = 3 THEN 1 ELSE 0 END) AS total_yayasan'),
        DB::raw('COUNT(lembaga.id) AS total_lembaga')
      )
      ->groupBy('kabupaten.id', 'kabupaten.nama_kabupaten')
      ->get();
  }

  public static function rekapLembagaByProvinsi()
  {
    return Provinsi::join('kabupaten', 'kabupaten.provinsi_id', '=', 'provinsi.id')
      ->leftJoin('lembaga', 'lembaga.kabupaten_id', '=', 'kabupaten.id')
      ->select(
        'provinsi.nama_provinsi',
        DB::raw('SUM(CASE WHEN lembaga.status = 1 THEN 1 ELSE 0 END) AS total_ormas'),
        DB::raw('SUM(CASE WHEN lembaga.status = 2 THEN 1 ELSE 0 END) AS total_lsm'),
        DB::raw('SUM(CASE WHEN lembaga.status = 3 THEN 1 ELSE 0 END) AS total_yayasan'),
        DB::raw('COUNT(lembaga.id) AS total_lembaga')
      )
      ->groupBy('provinsi.id', 'provinsi.nama_provinsi')
      ->get();
  }
}
