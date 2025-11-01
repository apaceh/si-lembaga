@extends('layouts.fullLayoutMaster')

@section('title', 'Data Lembaga')

@section('content')

<div class="container-fluid px-4">
  <h1 class="mt-4">Data Lembaga</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ url('') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Data Lembaga</li>
  </ol>

  <div class="card mb-4">
    <div class="card-body">
      <table id="datatable" class="table table-bordered dt-responsive nowrap" style="width:100%">
        <thead>
          <tr>
            <th width="5%">No</th>
            <th>Nama Lembaga</th>
            <th>Tanggal SK</th>
            <th>Ketua</th>
            <th>Sekretaris</th>
            <th>Bendahara</th>
            <th>Penerbit Surat Pengesahan</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Status</th>
            <th width="10%">Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

@endsection

@section('page-script')

<script type="text/javascript">
  $(document).ready(function() {

    var table = loadDataTable({
      table: '#datatable',
      url: `${base_url}/data-lembaga/datatable-lembaga`,
      data: function(data) {
        data._token = '{{ csrf_token() }}';
      },
      columns: [
        {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
        {data: 'nama_lembaga', name: 'nama_lembaga', orderable: false},
        {data: 'tgl_sk_dikeluarkan', name: 'tgl_sk_dikeluarkan', orderable: false},
        {data: 'nama_ketua', name: 'nama_ketua', orderable: false,},
        {data: 'nama_sekretaris', name: 'nama_sekretaris', orderable: false,},
        {data: 'nama_bendahara', name: 'nama_bendahara', orderable: false,},
        {data: 'penerbit_surat_pengesahan', name: 'penerbit_surat_pengesahan', orderable: false},
        {data: 'alamat', name: 'alamat', orderable: false},
        {data: 'no_hp', name: 'no_hp', orderable: false},
        {data: 'status', name: 'status', orderable: false},
        {data: 'action', orderable: false, searchable: false},
      ],
      buttons: [
        {
          text: 'Tambah Data',
          className: 'add-new btn btn-primary mt-50',
          attr: {
              'id': 'btn-tambah',
              'style': 'margin-left: 10px',
          },
          init: function (api, node, config) {
              $(node).removeClass('btn-secondary');
          }
        }
      ],
      columnDefs: true,
    });

    // show modal tambah
    $(document).on('click', '#btn-tambah', function(e) {
      e.preventDefault();

      loadModal({element: $(this), 
        title: "Tambah Data", 
        btnSize: "full", 
        btnText: "Tambah Data",
        modalSize: "modal-lg",
        url: `${base_url}/data-lembaga/load-tambah-lembaga`
      });
    });

    // submit form tambah
    $(document).on('submit', '#form-tambah', function(e) {
      e.preventDefault();

      clear_error_withStyle()

      ajaxPost({
        url: `${base_url}/data-lembaga/proses-tambah-lembaga`,
        form: new FormData(this),
        table: table
      });
    });

    // show modal edit
    $(document).on('click', '#btn-edit', function(e) {
      e.preventDefault();

      loadModal({element: $(this), 
        title: "Edit Editor", 
        url: `${base_url}/data-lembaga/load-edit-lembaga/${$(this).attr('data-id')}`,
        btnSize: "icon",
        btnIcon: `<i class="fas fa-edit"></i>`,
        modalSize: "modal-lg",
      });
    });

    // submit form edit
    $(document).on('submit', '#form-edit', function(e) {
      e.preventDefault();

      clear_error_withStyle()

      ajaxPost({
        url: `${base_url}/data-lembaga/proses-update-lembaga`,
        form: new FormData(this),
        table: table
      });
    });

    // delete data
    $(document).on('click', '#btn-hapus', function(e) {
      e.preventDefault();
      
      deleteConfirm({
        url: `${base_url}/data-lembaga/delete-lembaga`, 
        text: $(this).attr('data-text'),
        token: '{{ csrf_token() }}',
        id: $(this).attr('data-id'),
        table: table
      });
    });
  });
</script>
@endsection