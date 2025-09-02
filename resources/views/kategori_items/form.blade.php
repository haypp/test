@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $method == 'new' ? 'Tambah' : 'Edit' }} Kategori Item</h1>
    
    <form method="POST" action="{{ url('kategori-items/form-submit/' . $method . '/' . ($item->id ?? 0)) }}">
        @csrf
        <div class="form-group">
            <label>Kode</label>
            <input type="text" class="form-control" name="kode" required value="{{ $item->kode ?? '' }}">
        </div>

        <div class="form-group">
            <label>Nama</label>
            <input type="text" class="form-control" name="nama" required value="{{ $item->nama ?? '' }}">
        </div>

        <button class="btn btn-primary mt-3">Submit</button>
        <a href="{{ url('kategori-items') }}" class="btn btn-secondary mt-3">Cancel</a>
    </form>
</div>
@endsection
