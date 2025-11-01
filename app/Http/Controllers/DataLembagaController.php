<?php

namespace App\Http\Controllers;

use App\Http\Requests\LembagaCreateRequest;
use App\Http\Requests\LembagaUpdateRequest;
use App\Models\Kabupaten;
use App\Models\Lembaga;
use App\Models\LembagaAnggota;
use App\Models\Provinsi;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class DataLembagaController extends Controller
{
  public function index()
  {
    return view('contents.data-lembaga.index');
  }

  public function datatable(Request $request)
  {
    $table = Lembaga::join('lembaga_anggota as ketua', (function ($join) {
      $join->on('lembaga.id', '=', 'ketua.lembaga_id')
        ->where('ketua.jabatan', 1);
    }))
      ->join('lembaga_anggota as sekretaris', (function ($join) {
        $join->on('lembaga.id', '=', 'sekretaris.lembaga_id')
          ->where('sekretaris.jabatan', 2);
      }))
      ->join('lembaga_anggota as bendahara', (function ($join) {
        $join->on('lembaga.id', '=', 'bendahara.lembaga_id')
          ->where('bendahara.jabatan', 3);
      }))
      ->select('lembaga.*', 'ketua.nama_anggota as nama_ketua', 'sekretaris.nama_anggota as nama_sekretaris', 'bendahara.nama_anggota as nama_bendahara')
      ->get();

    return DataTables::of($table)
      ->addIndexColumn()
      ->addColumn('tgl_sk_dikeluarkan', function ($row) {
        return date('d-m-Y', strtotime($row->tgl_sk_dikeluarkan));
      })
      ->addColumn('status', function ($row) {
        switch ($row->status) {
          case '1':
            return "ORMAS";;
            break;
          case '2':
            return "LSM";;
            break;
          case '3':
            return "YAYASAN";;
            break;
          default:
            return '';
            break;
        }
      })
      ->addColumn('action', function ($row) {
        $btn_edit = '<a id="btn-edit" href="javascript:void(0);" data-id="' . $row->id . '" class="btn btn-sm btn-primary" title="Edit"><i class="fas fa-edit"></i></a>';

        $btn_hapus = '<a id="btn-hapus" href="javascript:void(0);" data-id="' . $row->id . '" data-text="' . $row->nama_lembaga . '" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></a>';

        $btn =
          $btn_edit .
          $btn_hapus;
        return $btn;
      })
      ->rawColumns(['action', 'status', 'tgl_sk_dikeluarkan'])
      ->make(true);
  }

  public function load_tambah_lembaga()
  {
    $data['kabupaten'] = Kabupaten::all();

    return view("contents.data-lembaga.modal-tambah", $data);
  }


  public function proses_tambah_lembaga(LembagaCreateRequest $request)
  {
    DB::beginTransaction();
    try {

      $dataLembaga = [
        'kabupaten_id' => $request->kabupaten_id,
        'nama_lembaga' => $request->nama_lembaga,
        'tgl_sk_dikeluarkan' => $request->tgl_sk_dikeluarkan,
        'penerbit_surat_pengesahan' => $request->penerbit_surat_pengesahan,
        'no_hp' => $request->no_hp,
        'alamat' => $request->alamat,
        'status' => $request->status,
      ];

      $lembaga = Lembaga::create($dataLembaga);

      $dataAnggota = [
        [
          'lembaga_id' => $lembaga->id,
          'nama_anggota' => $request->nama_ketua,
          'jabatan' => 1,
        ],
        [
          'lembaga_id' => $lembaga->id,
          'nama_anggota' => $request->nama_sekretaris,
          'jabatan' => 2,
        ],
        [
          'lembaga_id' => $lembaga->id,
          'nama_anggota' => $request->nama_bendahara,
          'jabatan' => 3,
        ],
      ];

      LembagaAnggota::insert($dataAnggota);

      DB::commit();
      return response()->json(['status' => true, 'message' => 'Berhasil menambahkan lembaga']);
    } catch (Exception $exception) {
      DB::rollBack();

      return response()->json(['status' => false, 'message' => 'Gagal. Periksa kembali form dan submit ulang.']);
    }
  }

  public function load_edit_lembaga($lembaga_id)
  {
    $data['kabupaten'] = Kabupaten::all();
    $data['lembaga'] = Lembaga::find($lembaga_id);
    $data['ketua'] = LembagaAnggota::where('lembaga_id', $lembaga_id)->where('jabatan', 1)->first()->nama_anggota;
    $data['sekretaris'] = LembagaAnggota::where('lembaga_id', $lembaga_id)->where('jabatan', 2)->first()->nama_anggota;
    $data['bendahara'] = LembagaAnggota::where('lembaga_id', $lembaga_id)->where('jabatan', 3)->first()->nama_anggota;


    return view("contents.data-lembaga.modal-edit", $data);
  }

  // proses update to db
  public function proses_update_lembaga(LembagaUpdateRequest $request)
  {

    DB::beginTransaction();
    try {

      $data = [
        'kabupaten_id' => $request->kabupaten_id,
        'nama_lembaga' => $request->nama_lembaga,
        'tgl_sk_dikeluarkan' => $request->tgl_sk_dikeluarkan,
        'penerbit_surat_pengesahan' => $request->penerbit_surat_pengesahan,
        'no_hp' => $request->no_hp,
        'alamat' => $request->alamat,
        'status' => $request->status,
      ];
      Lembaga::find($request->lembaga_id)->update($data);

      LembagaAnggota::where('lembaga_id', $request->lembaga_id)
        ->where('jabatan', 1)
        ->update(['nama_anggota' => $request->nama_ketua]);

      LembagaAnggota::where('lembaga_id', $request->lembaga_id)
        ->where('jabatan', 2)
        ->update(['nama_anggota' => $request->nama_sekretaris]);

      LembagaAnggota::where('lembaga_id', $request->lembaga_id)
        ->where('jabatan', 3)
        ->update(['nama_anggota' => $request->nama_bendahara]);

      DB::commit();
      return response()->json(['status' => true, 'message' => 'Berhasil memperbarui lembaga']);
    } catch (Exception $exception) {
      DB::rollBack();

      return response()->json(['status' => false, 'message' => 'Gagal. Periksa kembali form dan submit ulang.']);
    }
  }

  public function delete_lembaga(Request $request)
  {

    DB::beginTransaction();
    try {
      Lembaga::findOrFail($request->id)->delete();
      LembagaAnggota::where('lembaga_id', $request->id)->delete();

      DB::commit();
      return response()->json(['status' => true, 'message' => 'Berhasil Hapus Data']);
    } catch (Exception $exception) {
      DB::rollBack();

      return response()->json(['status' => false, 'message' => 'Gagal.']);
    }
  }
}
