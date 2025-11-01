@extends('layouts.fullLayoutMaster')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid px-4">
  <h1 class="mt-4">Dashboard</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
  </ol>

  <div class="card mb-4">
    <div class="card-header">
      <i class="fas fa-table me-1"></i>
      REKAPITULASI DATA LEMBAGA
    </div>
    <div class="card-body">
      <table id="datatable" class="table table-bordered" style="width:100%">
        <thead>
          <tr>
            <th rowspan="2">PROVINSI/KABUPATEN/KOTA</th>
            <th colspan="3">Status Lembaga</th>
            <th width="10%" rowspan="2">Total Lembaga</th>
          </tr>
          <tr>
            <th width="5%">ORMAS</th>
            <th width="5%">LSM</th>
            <th width="5%">YAYASAN</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($rekapProvinsi as $item)
          <tr>
            <td><strong>{{ $item->nama_provinsi }}</strong></td>
            <td><strong>{{ $item->total_ormas }}</strong></td>
            <td><strong>{{ $item->total_lsm }}</strong></td>
            <td><strong>{{ $item->total_yayasan }}</strong></td>
            <td><strong>{{ $item->total_lembaga }}</strong></td>
          </tr>
          @endforeach
          @foreach ($rekapKabupaten as $item)
          <tr>
            <td><strong>{{ $item->nama_kabupaten }}</strong></td>
            <td><strong>{{ $item->total_ormas }}</strong></td>
            <td><strong>{{ $item->total_lsm }}</strong></td>
            <td><strong>{{ $item->total_yayasan }}</strong></td>
            <td><strong>{{ $item->total_lembaga }}</strong></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection