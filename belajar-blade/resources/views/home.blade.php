@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    <h1>Daftar Produk</h1>
    
    {{-- Data produk dalam PHP --}}
    @php
        $products = [
            ['name' => 'Laptop', 'price' => 5000000, 'stock' => 10],
            ['name' => 'Mouse', 'price' => 50000, 'stock' => 0],
            ['name' => 'Keyboard', 'price' => 200000, 'stock' => 5],
        ];
    @endphp
    
    {{-- Loop data dengan @foreach --}}
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product['name'] }}</td>
                <td>Rp {{ number_format($product['price']) }}</td>
                <td>
                    {{-- Conditional dengan @if --}}
                    @if($product['stock'] > 0)
                        <span class="badge bg-success">Tersedia</span>
                    @else
                        <span class="badge bg-danger">Habis</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    {{-- Form dengan CSRF --}}
    <h2 class="mt-5">Tambah Produk</h2>
    <form action="/products" method="POST" class="col-md-6">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="price" class="form-control" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
@endsection