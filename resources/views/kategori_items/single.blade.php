@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Kategori Item: {{ $kategori->nama }}</h1>
    
    <div class="card">
        <div class="card-header">
            <h3>Detail Kategori</h3>
        </div>
        <div class="card-body">
            <p><strong>Kode:</strong> {{ $kategori->kode }}</p>
            <p><strong>Nama:</strong> {{ $kategori->nama }}</p>
        </div>
    </div>
    
    <div class="card mt-4">
        <div class="card-header">
            <h3>Items dengan Kategori ini</h3>
        </div>
        <div class="card-body">
            @if($kategori->masterItems->count() > 0)
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Harga Beli</th>
                            <th>Supplier</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategori->masterItems as $item)
                        <tr>
                            <td>{{ $item->kode }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->jenis }}</td>
                            <td>{{ $item->harga_beli }}</td>
                            <td>{{ $item->supplier }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>Tidak ada item dengan kategori ini.</p>
            @endif
        </div>
    </div>
    
    <div class="mt-3">
        <a href="{{ url('kategori-items') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ url('kategori-items/form/edit/' . $kategori->id) }}" class="btn btn-warning">Edit</a>
        <a href="{{ url('kategori-items/delete/' . $kategori->id) }}" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
    </div>
</div>
@endsection
