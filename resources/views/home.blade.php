@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Pendirian PT & CV Mudah</h1>
                <p class="lead mb-4">Solusi lengkap pendirian badan usaha dari tim profesional berpengalaman sejak 2011. Kelengkapan dokumen legal, virtual office, dan integrasi pembayaran otomatis.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('packages.index') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-check-circle"></i> Lihat Paket
                    </a>
                    <a href="{{ route('contact.index') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-phone"></i> Konsultasi
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <i class="fas fa-building" style="font-size: 8rem; opacity: 0.9;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Keunggulan Legalent</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-award" style="font-size: 2rem; color: var(--primary); margin-bottom: 15px;"></i>
                        <h5 class="card-title">Berpengalaman</h5>
                        <p class="card-text">Tim profesional sejak 2011 dengan ribuan klien puas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-check-double" style="font-size: 2rem; color: var(--success); margin-bottom: 15px;"></i>
                        <h5 class="card-title">Lengkap</h5>
                        <p class="card-text">Semua dokumen dan sertifikat dari instansi resmi.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-tachometer-alt" style="font-size: 2rem; color: var(--danger); margin-bottom: 15px;"></i>
                        <h5 class="card-title">Cepat</h5>
                        <p class="card-text">Proses singkat dengan pengurusan all-in-one.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-shield-alt" style="font-size: 2rem; color: #8b5cf6; margin-bottom: 15px;"></i>
                        <h5 class="card-title">Aman</h5>
                        <p class="card-text">Sistem pembayaran terenkripsi dan terpercaya.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Packages -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Paket Unggulan</h2>
        <div class="row g-4">
            @forelse($featuredPackages as $package)
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $package->name }}</h5>
                            <p class="text-muted small">{{ $package->category }}</p>
                            <div class="mb-3">
                                <span class="badge-price">Rp {{ number_format($package->selling_price, 0, ',', '.') }}</span>
                                @if($package->original_price > $package->selling_price)
                                    <span class="text-muted text-decoration-line-through small">Rp {{ number_format($package->original_price, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            <p class="card-text small text-muted">{{ Str::limit($package->description, 80) }}</p>
                        </div>
                        <div class="card-footer bg-white border-top">
                            <a href="{{ route('packages.show', $package->id) }}" class="btn btn-sm btn-primary w-100">
                                <i class="fas fa-arrow-right"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">
                    <p>Paket tidak tersedia saat ini</p>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('packages.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-eye"></i> Lihat Semua Paket
            </a>
        </div>
    </div>
</section>

<!-- Recent Articles -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Artikel Terbaru</h2>
        <div class="row g-4">
            @forelse($recentArticles as $article)
                <div class="col-md-4">
                    <div class="card h-100">
                        @if($article->featured_image)
                            <img src="{{ Storage::url($article->featured_image) }}" class="card-img-top" alt="{{ $article->title }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-image" style="font-size: 3rem; color: #cbd5e1;"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $article->title }}</h5>
                            <p class="card-text text-muted small">{{ $article->excerpt ?? Str::limit($article->content, 100) }}</p>
                            <small class="text-muted">{{ $article->published_at->diffForHumans() }}</small>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-sm btn-outline-primary w-100">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">
                    <p>Belum ada artikel</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary) 0%, #3b82f6 100%); color: white;">
    <div class="container text-center">
        <h2 class="mb-4">Siap Mulai Bisnis Anda?</h2>
        <p class="lead mb-4">Hubungi tim Legalent hari ini untuk konsultasi gratis</p>
        <a href="{{ route('contact.index') }}" class="btn btn-light btn-lg">
            <i class="fas fa-envelope"></i> Hubungi Kami Sekarang
        </a>
    </div>
</section>
@endsection
