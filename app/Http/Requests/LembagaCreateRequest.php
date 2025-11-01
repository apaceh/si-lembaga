<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LembagaCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'kabupaten_id' => 'required',
            'nama_lembaga' => 'required',
            'tgl_sk_dikeluarkan' => 'required',
            'penerbit_surat_pengesahan' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required|regex:/^[0-9]+$/',
            'nama_ketua' => 'required',
            'nama_sekretaris' => 'required',
            'nama_bendahara' => 'required',
            'status' => 'required|integer',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'kabupaten_id.required' => 'Pilih Kabupaten/Kota',
            'nama_lembaga.required' => 'Masukkan nama lembaga',
            'tgl_sk_dikeluarkan.required' => 'Pilih tanggal SK',
            'penerbit_surat_pengesahan.required' => 'Masukkan penerbit surat pengesahan',
            'alamat.required' => 'Masukkan alamat',
            'no_hp.required' => 'Masukkan no hp',
            'nama_ketua.required' => 'Masukkan nama ketua',
            'nama_sekretaris.required' => 'Masukkan nama sekretaris',
            'nama_bendahara.required' => 'Masukkan nama bendahara',
            'status.required' => 'Pilih status lembaga',
        ];
    }
}
