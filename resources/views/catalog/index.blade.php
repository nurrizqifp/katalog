@extends('layouts.app')

@section('title', 'Katalog')
@section('meta_description', 'Jelajahi semua proyek dalam katalog.')

@section('content')
<div class="container">
    <h1 class="page-title">Capstone 2025</h1>
    <p class="page-subtitle">{{ $projects->total() }} proyek tersedia</p>

    @if($projects->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">&#9741;</div>
            <p class="empty-state-text">Belum ada proyek.</p>
        </div>
    @else
        <div class="catalog-grid">
             @foreach($projects as $project)
                @php
                    $projectLink = $project->target_url ?: "/detail/{$project->slug}";
                    $isExternal = !empty($project->target_url);
                @endphp
                <article class="card">
                    <a href="{{ $projectLink }}" {{ $isExternal ? 'target="_blank" rel="noopener"' : '' }} class="card-clickable-area">
                        <div class="card-thumb">
                            @if($project->thumbnail)
                                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" loading="lazy">
                            @else
                                <div class="card-thumb-placeholder">&#9676;</div>
                            @endif
                        </div>
                        <div class="card-body">
                            <h2 class="card-title">{{ $project->title }}</h2>
                            @if($project->description)
                                <p class="card-desc">{{ $project->description }}</p>
                            @endif
                        </div>
                    </a>
                    <div class="card-body" style="padding-top: 0; flex: 0;">
                        <div class="card-footer">
                            <span class="tag {{ $project->getStatusTagClass() }}">{{ $project->status }}</span>
                            <div class="meta-row">
                                <span class="meta-item">&#128065; {{ number_format($project->views) }}</span>
                                <span class="meta-item">&#128172; {{ $project->comments()->where('is_approved', true)->count() }}</span>
                            </div>
                        </div>
                        <div style="display: flex; gap: 0.5rem; margin-top: 0.75rem;">
                            <a href="/detail/{{ $project->slug }}" class="btn btn-ghost btn-sm" style="flex: 1; justify-content: center;">Detail</a>
                            @if($project->target_url)
                                <a href="{{ $project->target_url }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm" style="flex: 1; justify-content: center;">Lihat Proyek</a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($projects->lastPage() > 1)
            <nav class="pagination" aria-label="Navigasi halaman">
                @if($projects->onFirstPage())
                    <span class="page-link disabled">&laquo;</span>
                @else
                    <a class="page-link" href="{{ $projects->previousPageUrl() }}">&laquo;</a>
                @endif

                @foreach($projects->getUrlRange(max(1, $projects->currentPage() - 2), min($projects->lastPage(), $projects->currentPage() + 2)) as $page => $url)
                    @if($page == $projects->currentPage())
                        <span class="page-link active">{{ $page }}</span>
                    @else
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if($projects->hasMorePages())
                    <a class="page-link" href="{{ $projects->nextPageUrl() }}">&raquo;</a>
                @else
                    <span class="page-link disabled">&raquo;</span>
                @endif
            </nav>
        @endif
    @endif
</div>
@endsection
