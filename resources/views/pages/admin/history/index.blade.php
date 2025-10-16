@extends('layouts.admin.main')
@section('title', 'Admin History Pembelian Produk')
@section('content')
<div class="main-content">
<section class="section">
<div class="section-header">
<h1>History Pembelian Produk</h1>
<div class="section-header-breadcrumb">
<div class="breadcrumb-item active">
<a href="{{ route('admin.dashboard') 
}}">Dashboard</a>
</div>
<div class="breadcrumb-item">History Pembelian 
Produk</div>
</div>
</div>
<div class="card-body">
<div class="table-responsive">
<table class="table table-bordered table-md">
<tr>
<th>#</th>
<th>Nama Pembeli</th>
<th>Nama Produk</th>
<th>Total Harga</th>
<th>Action</th>
</tr>
@php
$no = 0;
@endphp
@forelse ($data as $item)
<tr>
<td>{{ $no += 1 }}</td>
<td>{{ $item->user->name }}</td>
<td>{{ $item->product->name }}</td>
<td>{{ $item->total_harga }}</td>
<td>
<a href="{{ route('admin.history.show', 
$item->id) }}" class="badge badge-info">Detail</a>
</td>
</tr>
@empty
<td colspan="5" class="text-center">
Data Pembelian Kosong </td>
@endforelse
</table>
</div>
</div>
</section>
</div>
@endsection