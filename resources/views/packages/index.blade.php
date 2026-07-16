@extends('layouts.app')

@section('title', 'Daftar Paket')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 mb-3">Paket Layanan Kami</h1>
        <p class="lead text-muted">Pilih paket yang sesuai dengan kebutuhan bisnis Anda</p>
    </div>

    @foreach($packages as $category => $categoryPackages)
        <h2 class="mb-4 mt-5">{{ $category }}</h2>
        <div class="row g-4 mb-5">
            @foreach($categoryPackages as $package)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title mb-2">{{ $package->name }}</h5>
                            
                            <div class="mb-3">
                                <div class="badge-price">Rp {{ number_format($package->selling_price, 0, ',', '.') }}</div>
                                @if($package->original_price > $package->selling_price)
                                    <br>
                                    <span class="text-muted text-decoration-line-through small">
                                        Rp {{ number_format($package->original_price, 0, ',', '.') }}
                                    </span>
                                    <span class="badge bg-danger">
                                        Hemat Rp {{ number_format($package->original_price - $package->selling_price, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>

                            @if($package->description)
                                <p class="card-text text-muted small mb-3">{{ $package->description }}</p>
                            @endif

                            @if($package->features && is_array($package->features))
                                <ul class="list-unstyled small mb-3">
                                    @foreach($package->features as $feature)
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success"></i>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="card-footer bg-white border-top">
                            @auth
                                <a href="{{ route('orders.create', $package->id) }}" class="btn btn-primary w-100 btn-sm">
                                    <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary w-100 btn-sm">
                                    <i class="fas fa-sign-in-alt"></i> Login untuk Pesan
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach

    <!-- CTA Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="alert alert-info" role="alert">
                <h5 class="alert-heading">
                    <i class="fas fa-question-circle"></i> Butuh Bantuan Memilih Paket?
                </h5>
                <p class="mb-0">Hubungi tim kami untuk konsultasi gratis dan dapatkan rekomendasi paket terbaik untuk bisnis Anda.</p>
                <a href="{{ route('contact.index') }}" class="btn btn-info btn-sm mt-2">Konsultasi Gratis</a>
            </div>
        </div>
    </div>
</div>
@endsection
