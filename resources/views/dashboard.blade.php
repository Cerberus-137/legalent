@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-4">Dashboard</h2>
            
            <div class="alert alert-info" role="alert">
                <i class="fas fa-check-circle"></i>
                Selamat datang, <strong>{{ auth()->user()->name }}</strong>!
            </div>

            @if(auth()->user()->is_admin)
                <h5 class="mb-3">Panel Admin</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="card-title text-muted">Total Pesanan</h6>
                                <h3 class="text-primary">{{ \App\Models\Order::count() }}</h3>
                                <a href="{{ route('orders.admin') }}" class="btn btn-sm btn-outline-primary mt-2">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="card-title text-muted">Kontak Masuk</h6>
                                <h3 class="text-primary">{{ \App\Models\Contact::where('status', 'new')->count() }}</h3>
                                <a href="{{ route('contact.dashboard') }}" class="btn btn-sm btn-outline-primary mt-2">
                                    Lihat Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="list-group">
                    <a href="{{ route('articles.create') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-pencil-alt"></i> Buat Artikel Baru
                    </a>
                    <a href="{{ route('contact.dashboard') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-envelope"></i> Kelola Pesan Kontak
                    </a>
                    <a href="{{ route('orders.admin') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-shopping-cart"></i> Kelola Pesanan
                    </a>
                </div>
            @else
                <h5 class="mb-3">Pesanan Anda</h5>
                @php
                    $orders = auth()->user()->orders;
                @endphp
                
                @if($orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No. Pesanan</th>
                                    <th>Paket</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td><strong>{{ $order->order_number }}</strong></td>
                                        <td>{{ $order->package->name }}</td>
                                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td>
                                            @switch($order->status)
                                                @case('pending')
                                                    <span class="badge bg-warning">Menunggu Pembayaran</span>
                                                    @break
                                                @case('paid')
                                                    <span class="badge bg-success">Terbayar</span>
                                                    @break
                                                @case('processing')
                                                    <span class="badge bg-info">Diproses</span>
                                                    @break
                                                @case('completed')
                                                    <span class="badge bg-success">Selesai</span>
                                                    @break
                                                @case('cancelled')
                                                    <span class="badge bg-danger">Dibatalkan</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td>{{ $order->created_at->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle"></i> Anda belum memiliki pesanan. 
                        <a href="{{ route('packages.index') }}">Lihat paket kami sekarang</a>
                    </div>
                @endif
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="card-title mb-3">Info Akun</h5>
                    <dl class="row">
                        <dt class="col-sm-4">Nama:</dt>
                        <dd class="col-sm-8">{{ auth()->user()->name }}</dd>

                        <dt class="col-sm-4">Email:</dt>
                        <dd class="col-sm-8">{{ auth()->user()->email }}</dd>

                        <dt class="col-sm-4">Telepon:</dt>
                        <dd class="col-sm-8">{{ auth()->user()->phone ?? '-' }}</dd>

                        <dt class="col-sm-4">Perusahaan:</dt>
                        <dd class="col-sm-8">{{ auth()->user()->company_name ?? '-' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Bantuan</h5>
                    <a href="{{ route('contact.index') }}" class="btn btn-sm btn-outline-primary w-100 mb-2">
                        <i class="fas fa-envelope"></i> Hubungi Kami
                    </a>
                    <a href="{{ route('packages.index') }}" class="btn btn-sm btn-outline-primary w-100">
                        <i class="fas fa-box"></i> Lihat Paket
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
