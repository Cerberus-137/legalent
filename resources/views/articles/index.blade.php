@extends('layouts.app')

@section('title', 'Artikel')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h1>Blog & Artikel</h1>
        @auth
            @if(auth()->user()->is_admin)
                <a href="{{ route('articles.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Buat Artikel Baru
                </a>
            @endif
        @endauth
    </div>

    @if($articles->count() > 0)
        <div class="row g-4 mb-5">
            @foreach($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        @if($article->featured_image)
                            <img src="{{ Storage::url($article->featured_image) }}" 
                                 class="card-img-top" alt="{{ $article->title }}" 
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <i class="fas fa-image" style="font-size: 3rem; color: #cbd5e1;"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $article->title }}</h5>
                            <p class="card-text text-muted small">
                                {{ $article->excerpt ?? Str::limit($article->content, 100, '...') }}
                            </p>
                            <small class="text-muted">
                                <i class="fas fa-calendar"></i> 
                                {{ $article->published_at->format('d M Y') }}
                            </small>
                        </div>
                        <div class="card-footer bg-white border-top">
                            <a href="{{ route('articles.show', $article->slug) }}" 
                               class="btn btn-sm btn-outline-primary w-100">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row">
            <div class="col-12">
                {{ $articles->links() }}
            </div>
        </div>
    @else
        <div class="alert alert-info" role="alert">
            <i class="fas fa-info-circle"></i> Belum ada artikel yang dipublikasikan
        </div>
    @endif
</div>
@endsection
