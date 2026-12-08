@extends('layouts.app')

@section('content')
<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{ url('master-items/form/new') }}" class="btn btn-secondary">+ Master Items Baru</a>
            </div>
            <div class="form-group mb-2 d-flex gap-2">
                <a href="{{ url('master-items/form/new') }}" class="btn btn-secondary">+ Master Items Baru</a>
                <a href="{{ url('master-items/excel') }}" class="btn btn-success">Download Excel</a>
            </div>

            <div class="form-group mb-2">
                <label>Download PDF per Kategori:</label><br>
                <a href="{{ url('master-items/pdf/Obat') }}" class="btn btn-sm btn-danger">PDF Obat</a>
                <a href="{{ url('master-items/pdf/Alkes') }}" class="btn btn-sm btn-danger">PDF Alkes</a>
                <a href="{{ url('master-items/pdf/Matkes') }}" class="btn btn-sm btn-danger">PDF Matkes</a>
                <a href="{{ url('master-items/pdf/Umum') }}" class="btn btn-sm btn-danger">PDF Umum</a>
                <a href="{{ url('master-items/pdf/ATK') }}" class="btn btn-sm btn-danger">PDF ATK</a>
            </div>

            <div class="card">
                <div class="card-header">Daftar Master Items</div>

                <div class="card-body">
                    @include('master_items.index.filter')
                    @include('master_items.index.table')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
    @include('master_items.index.js')
@endsection