@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-6">
            <h2 class="mb-4">Hubungi Kami</h2>
            <p class="text-muted mb-4">
                Punya pertanyaan atau butuh konsultasi? Isi formulir di bawah dan tim kami akan menghubungi Anda segera.
            </p>

            <form method="POST" action="{{ route('contact.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap *</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Nomor Telepon</label>
                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                           id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label">Subjek *</label>
                    <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                           id="subject" name="subject" value="{{ old('subject') }}" required>
                    @error('subject')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Pesan *</label>
                    <textarea class="form-control @error('message') is-invalid @enderror" 
                              id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                    @error('message')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-paper-plane"></i> Kirim Pesan
                </button>
            </form>
        </div>

        <div class="col-lg-6">
            <div class="card bg-light border-0 mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-map-marker-alt text-primary"></i> Kantor
                    </h5>
                    <p class="card-text">
                        Jl. Jakarta No. 123<br>
                        Jakarta, Indonesia 12345
                    </p>
                </div>
            </div>

            <div class="card bg-light border-0 mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-phone text-primary"></i> Telepon
                    </h5>
                    <p class="card-text">
                        <strong>+62 (123) 4567-8910</strong><br>
                        <strong>+62 (123) 4567-8920</strong>
                    </p>
                </div>
            </div>

            <div class="card bg-light border-0 mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-envelope text-primary"></i> Email
                    </h5>
                    <p class="card-text">
                        <strong>info@legalent.my.id</strong><br>
                        <strong>support@legalent.my.id</strong>
                    </p>
                </div>
            </div>

            <div class="card bg-light border-0">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-clock text-primary"></i> Jam Kerja
                    </h5>
                    <p class="card-text">
                        Senin - Jumat: 09:00 - 17:00<br>
                        Sabtu: 09:00 - 13:00<br>
                        Minggu: Libur
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
