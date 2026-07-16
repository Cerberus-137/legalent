@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-lg-6">
            <h1 class="display-5 mb-4">Tentang Legalent</h1>
            <p class="lead text-muted">
                Kami adalah penyedia layanan pendirian badan usaha dan konsultasi legal terpercaya di Indonesia.
            </p>
            
            <h5 class="mt-4 mb-3">Pengalaman & Kepercayaan</h5>
            <p>
                Sejak tahun 2011, Legalent telah melayani ribuan klien dari berbagai industri untuk mendirikan PT, CV, dan mengelola aspek legal bisnis mereka. Tim kami terdiri dari profesional berpengalaman yang memahami kompleksitas regulasi bisnis di Indonesia.
            </p>

            <h5 class="mt-4 mb-3">Visi & Misi</h5>
            <p>
                <strong>Visi:</strong> Menjadi mitra terpercaya dalam setiap langkah pertumbuhan bisnis Anda.
            </p>
            <p>
                <strong>Misi:</strong> Menyediakan layanan legal dan administrasi bisnis yang lengkap, cepat, dan terjangkau dengan standar kualitas internasional.
            </p>
        </div>
        <div class="col-lg-6">
            <div class="bg-light p-5 rounded text-center">
                <i class="fas fa-award" style="font-size: 5rem; color: var(--primary); opacity: 0.7;"></i>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row g-4 mb-5">
        <div class="col-md-3 text-center">
            <div class="card border-0 bg-light">
                <div class="card-body">
                    <h3 class="text-primary" style="font-size: 2.5rem;">13+</h3>
                    <p class="text-muted">Tahun Pengalaman</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 text-center">
            <div class="card border-0 bg-light">
                <div class="card-body">
                    <h3 class="text-primary" style="font-size: 2.5rem;">5000+</h3>
                    <p class="text-muted">Klien Puas</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 text-center">
            <div class="card border-0 bg-light">
                <div class="card-body">
                    <h3 class="text-primary" style="font-size: 2.5rem;">30+</h3>
                    <p class="text-muted">Tim Profesional</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 text-center">
            <div class="card border-0 bg-light">
                <div class="card-body">
                    <h3 class="text-primary" style="font-size: 2.5rem;">24/7</h3>
                    <p class="text-muted">Dukungan Pelanggan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Layanan -->
    <h2 class="mb-5 text-center">Layanan Kami</h2>
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-building text-primary"></i> Pendirian Badan Usaha
                    </h5>
                    <p class="card-text">
                        Pendirian PT, CV, PT Perorangan dengan semua dokumen legal dan sertifikat resmi dari instansi pemerintah.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-trademark text-primary"></i> Pendaftaran Merek & HKI
                    </h5>
                    <p class="card-text">
                        Layanan pendaftaran merek, hak cipta, dan paten dengan dukungan analisa menyeluruh.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-map-marker-alt text-primary"></i> Virtual Office
                    </h5>
                    <p class="card-text">
                        Alamat domisili profesional untuk kebutuhan legal dan domisili usaha Anda.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-calculator text-primary"></i> Konsultasi Pajak & Keuangan
                    </h5>
                    <p class="card-text">
                        Layanan pengelolaan pajak, pelaporan, dan konsultasi keuangan bisnis.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Keunggulan Kompetitif -->
    <h2 class="mb-5 text-center">Mengapa Memilih Kami?</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="text-center">
                <i class="fas fa-check-double" style="font-size: 2.5rem; color: var(--success); margin-bottom: 15px;"></i>
                <h5>Komprehensif</h5>
                <p class="text-muted">Semua layanan dalam satu tempat dari pendirian hingga pemeliharaan izin.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-center">
                <i class="fas fa-bolt" style="font-size: 2.5rem; color: var(--danger); margin-bottom: 15px;"></i>
                <h5>Cepat & Efisien</h5>
                <p class="text-muted">Proses yang dipercepat dengan sistem online untuk kemudahan Anda.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-center">
                <i class="fas fa-dollar-sign" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                <h5>Harga Kompetitif</h5>
                <p class="text-muted">Paket yang terjangkau dengan value maksimal untuk bisnis Anda.</p>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="row mt-5">
        <div class="col-12 text-center">
            <hr class="my-5">
            <h3 class="mb-4">Siap Memulai Perjalanan Bisnis Anda?</h3>
            <a href="{{ route('packages.index') }}" class="btn btn-primary btn-lg me-2">
                <i class="fas fa-eye"></i> Lihat Paket
            </a>
            <a href="{{ route('contact.index') }}" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-envelope"></i> Hubungi Tim Kami
            </a>
        </div>
    </div>
</div>
@endsection
