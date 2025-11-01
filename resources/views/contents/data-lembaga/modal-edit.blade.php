<!-- Add role form -->
<form id="form-edit" class="row">
  @csrf
  <input type="hidden" name="lembaga_id" value="{{ $lembaga->id }}" />

  <div class="col-12 mb-1">
    <label class="form-label" for="kabupaten_id">Kabupaten/Kota <span class="text-danger">*</span></label>
    <select class="select2 form-select" name="kabupaten_id" id="kabupaten_id" data-placeholder="Pilih Kabupaten/Kota">
      <option value="">-- Pilih Kabupaten/Kota --</option>
      @foreach ($kabupaten as $item)
      <option value="{{ $item->id }}" {{ $item->id == $lembaga->kabupaten_id ? 'selected' : '' }}>{{
        $item->nama_kabupaten }}</option>
      @endforeach
    </select>
    <small id="kabupaten_id" class="text-danger d-none"></small>
  </div>

  <div class="col-md-12 mt-1">
    <label class="form-label" for="nama_lembaga">Nama Lembaga <span class="text-danger">*</span></label>
    <input type="text" id="nama_lembaga" name="nama_lembaga" class="form-control" placeholder="Nama Lembaga"
      value="{{ $lembaga->nama_lembaga }}" />
    <small class="text-danger d-none" id="nama_lembaga"></small>
  </div>

  <div class="col-md-12 mt-1">
    <label class="form-label" for="tgl_sk_dikeluarkan">Tanggal SK Dikeluarkan<span class="text-danger">*</span></label>
    <input type="date" id="tgl_sk_dikeluarkan" name="tgl_sk_dikeluarkan" class="form-control" placeholder="Tanggal SK"
      value="{{ $lembaga->tgl_sk_dikeluarkan }}" />
    <small class="text-danger d-none" id="tgl_sk_dikeluarkan"></small>
  </div>

  <div class="col-md-12 mt-1">
    <label class="form-label" for="penerbit_surat_pengesahan">Penerbit Surat Pengesahan <span
        class="text-danger">*</span></label>
    <input type="text" id="penerbit_surat_pengesahan" name="penerbit_surat_pengesahan" class="form-control"
      placeholder="Penerbit Surat Pengesahan" value="{{ $lembaga->penerbit_surat_pengesahan }}" />
    <small class="text-danger d-none" id="penerbit_surat_pengesahan"></small>
  </div>

  <div class="col-md-12 mt-1">
    <label class="form-label" for="alamat">Alamat <span class="text-danger">*</span></label>
    <input type="text" id="alamat" name="alamat" class="form-control" placeholder="Alamat"
      value="{{ $lembaga->alamat }}" />
    <small class="text-danger d-none" id="alamat"></small>
  </div>

  <div class="col-md-6 mt-1">
    <label class="form-label" for="no_hp">No HP Lembaga <span class="text-danger">*</span></label>
    <input type="number" id="no_hp" name="no_hp" class="form-control" placeholder="08xxxx"
      value="{{ $lembaga->no_hp }}" />
    <small class="text-danger d-none" id="no_hp"></small>
  </div>

  <div class="col-md-6 mt-1">
    <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
    <select class="select2 form-select" name="status" id="status" data-placeholder="Status">
      <option value="1" {{ $lembaga->status == 1 ? 'selected' : '' }}>ORMAS</option>
      <option value="2" {{ $lembaga->status == 2 ? 'selected' : '' }}>LSM</option>
      <option value="3" {{ $lembaga->status == 3 ? 'selected' : '' }}>YAYASAN</option>
    </select>
    <small id="status" class="text-danger d-none"></small>
  </div>

  <div class="col-md-12 mt-1">
    <label class="form-label" for="nama_ketua">Nama Ketua <span class="text-danger">*</span></label>
    <input type="text" id="nama_ketua" name="nama_ketua" class="form-control" placeholder="Nama Ketua"
      value="{{ $ketua }}" />
    <small class="text-danger d-none" id="nama_ketua"></small>
  </div>

  <div class="col-md-12 mt-1">
    <label class="form-label" for="nama_sekretaris">Nama Sekretaris <span class="text-danger">*</span></label>
    <input type="text" id="nama_sekretaris" name="nama_sekretaris" class="form-control" placeholder="Nama Sekretaris"
      value="{{ $sekretaris }}" />
    <small class="text-danger d-none" id="nama_sekretaris"></small>
  </div>

  <div class="col-md-12 mt-1">
    <label class="form-label" for="nama_bendahara">Nama Bendahara <span class="text-danger">*</span></label>
    <input type="text" id="nama_bendahara" name="nama_bendahara" class="form-control" placeholder="Nama Bendahara"
      value="{{ $bendahara }}" />
    <small class="text-danger d-none" id="nama_bendahara"></small>
  </div>

  <div class="col-12 text-center mt-2">
    <button type="submit" class="btn btn-primary me-1" id="btnSaveModal">Submit</button>
    <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">
      Discard
    </button>
  </div>
</form>
<!--/ Add role form -->