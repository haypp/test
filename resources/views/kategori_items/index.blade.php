@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Kategori Items</h1>
    
    @include('kategori_items.filter')
    
    <div class="mt-3">
        <a href="{{ url('kategori-items/form/new') }}" class="btn btn-primary">Tambah Kategori</a>
    </div>
    
    @include('kategori_items.table')
    
    @include('kategori_items.js')
</div>
@endsection
