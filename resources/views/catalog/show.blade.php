@extends('layouts.app')

@section('title', $project->title . ' | Katalog')
@section('meta_description', $project->description ?: 'Detail proyek ' . $project->title)

@section('content')
<div class="container">
    <div x-data="thumbnailEdit('{{ $project->thumbnail ? '/storage/' . $project->thumbnail : '' }}')" class="detail-hero">
        <template x-if="previewUrl">
            <img :src="previewUrl" alt="{{ $project->title }}">
        </template>
        <template x-if="!previewUrl">
            <div class="detail-hero-placeholder">&#9676;</div>
        </template>

        @if(auth()->check() && auth()->user()->isAdmin())
            <label class="hero-edit-badge" :style="uploading ? 'opacity:0.5;pointer-events:none;' : ''">
                <span x-show="!uploading">Ubah Thumbnail</span>
                <span x-show="uploading">Mengunggah...</span>
                <input type="file" @change="upload($event, {{ $project->id }})" accept="image/*" style="display:none;">
            </label>
            <div x-show="uploading" class="hero-uploading">
                <span>Mengunggah...</span>
            </div>
        @endif
    </div>

    <div class="detail-header">
        <div class="detail-meta" style="margin-bottom:0.75rem;">
            <a href="/" class="btn btn-ghost btn-sm">&larr; Kembali</a>
            <span class="tag {{ $project->getStatusTagClass() }}">{{ $project->status }}</span>
        </div>

        @if(auth()->check() && auth()->user()->isAdmin())
            <div x-data="inlineEdit('{{ addslashes($project->title) }}')" class="inline-edit-wrap" style="margin-bottom:0.5rem;">
                <template x-if="!editing">
                    <h1 class="detail-title inline-edit-display" @click="start()" x-text="value"></h1>
                </template>
                <template x-if="editing">
                    <div>
                        <input class="inline-edit-field form-input" type="text" x-model="value" style="font-size:1.6rem;font-weight:700;">
                        <div class="inline-edit-actions">
                            <button class="btn btn-primary btn-sm" :disabled="saving" @click="save({{ $project->id }}, 'title')" x-text="saving ? 'Menyimpan...' : 'Simpan'"></button>
                            <button class="btn btn-ghost btn-sm" @click="cancel()">Batal</button>
                        </div>
                    </div>
                </template>
            </div>

            <div x-data="inlineEdit('{{ addslashes($project->description ?? '') }}')" class="inline-edit-wrap" style="margin-bottom:1rem;">
                <template x-if="!editing">
                    <p class="inline-edit-display" style="color:var(--muted)" @click="start()" x-text="value || 'Tambah deskripsi...'"></p>
                </template>
                <template x-if="editing">
                    <div>
                        <input class="inline-edit-field form-input" type="text" x-model="value" placeholder="Deskripsi singkat...">
                        <div class="inline-edit-actions">
                            <button class="btn btn-primary btn-sm" :disabled="saving" @click="save({{ $project->id }}, 'description')" x-text="saving ? 'Menyimpan...' : 'Simpan'"></button>
                            <button class="btn btn-ghost btn-sm" @click="cancel()">Batal</button>
                        </div>
                    </div>
                </template>
            </div>

            <div x-data="inlineEdit('{{ addslashes($project->status) }}')" class="inline-edit-wrap" style="margin-bottom:1rem;">
                <template x-if="!editing">
                    <button class="btn btn-ghost btn-sm" @click="start()">Ubah Status: <span x-text="value"></span></button>
                </template>
                <template x-if="editing">
                    <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
                        <select class="form-select" x-model="value" style="width:auto;">
                            <option value="Aktif">Aktif</option>
                            <option value="Segera Hadir">Segera Hadir</option>
                            <option value="Arsip">Arsip</option>
                        </select>
                        <button class="btn btn-primary btn-sm" :disabled="saving" @click="save({{ $project->id }}, 'status')" x-text="saving ? 'Menyimpan...' : 'Simpan'"></button>
                        <button class="btn btn-ghost btn-sm" @click="cancel()">Batal</button>
                    </div>
                </template>
            </div>

            <div x-data="inlineEdit('{{ addslashes($project->target_url ?? '') }}')" class="inline-edit-wrap" style="margin-bottom:1.5rem;">
                <template x-if="!editing">
                    <button class="btn btn-ghost btn-sm" @click="start()">&#9998; <span x-text="value ? 'Edit Link: ' + value : 'Tambah Link Eksternal / Target URL...'"></span></button>
                </template>
                <template x-if="editing">
                    <div style="display:flex;flex-direction:column;gap:0.5rem;">
                        <input class="inline-edit-field form-input" type="url" x-model="value" placeholder="https://contoh.com">
                        <div class="inline-edit-actions" style="margin-top:0;">
                            <button class="btn btn-primary btn-sm" :disabled="saving" @click="save({{ $project->id }}, 'target_url')" x-text="saving ? 'Menyimpan...' : 'Simpan'"></button>
                            <button class="btn btn-ghost btn-sm" @click="cancel()">Batal</button>
                        </div>
                    </div>
                </template>
            </div>
        @else
            <h1 class="detail-title">{{ $project->title }}</h1>
            @if($project->description)
                <p style="color:var(--muted);margin-bottom:1rem;">{{ $project->description }}</p>
            @endif
        @endif
        
        @if($project->target_url)
            <div style="margin-bottom: 1.5rem;">
                <a href="{{ $project->target_url }}" target="_blank" rel="noopener" class="btn btn-primary">Kunjungi Website &nearr;</a>
            </div>
        @endif

        <div class="detail-meta">
            <span class="meta-item" style="font-size:0.85rem;color:var(--muted);">&#128065; {{ number_format($project->views) }} tampilan</span>
            <span class="meta-item" style="font-size:0.85rem;color:var(--muted);">&#128172; {{ $comments->count() }} komentar</span>
        </div>
    </div>

    @if(auth()->check() && auth()->user()->isAdmin())
        <div x-data="inlineEdit('{{ addslashes($project->content ?? '') }}')" class="inline-edit-wrap" style="margin-bottom:2rem;">
            <template x-if="!editing">
                <div class="detail-content" @click="start()">
                    <div class="inline-edit-display" style="min-height:4rem;white-space:pre-wrap;" x-text="value || 'Klik untuk tambah konten...'"></div>
                </div>
            </template>
            <template x-if="editing">
                <div>
                    <textarea class="inline-edit-field" x-model="value" rows="10" placeholder="Konten detail proyek..."></textarea>
                    <div class="inline-edit-actions">
                        <button class="btn btn-primary btn-sm" :disabled="saving" @click="save({{ $project->id }}, 'content')" x-text="saving ? 'Menyimpan...' : 'Simpan'"></button>
                        <button class="btn btn-ghost btn-sm" @click="cancel()">Batal</button>
                    </div>
                </div>
            </template>
        </div>
    @elseif($project->content)
        <div class="detail-content">
            {!! nl2br(e($project->content)) !!}
        </div>
    @endif

    <div class="comments-section">
        <h2 class="comments-title">Komentar ({{ $comments->count() }})</h2>

        @if($comments->isEmpty())
            <p style="color:var(--muted);font-size:0.9rem;margin-bottom:1.5rem;">Belum ada komentar.</p>
        @else
            <div class="comment-list">
                @foreach($comments as $comment)
                    <div class="comment-item">
                        <div class="comment-author">{{ $comment->user->name }}</div>
                        <div class="comment-date">{{ $comment->created_at->format('d M Y, H:i') }}</div>
                        <div class="comment-body">{{ $comment->body }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="comment-form" x-data="commentForm({{ $project->id }}, '{{ route('login') }}?redirect=/detail/{{ $project->slug }}')">
            <h3 style="font-size:0.95rem;font-weight:600;margin-bottom:1rem;">Tulis Komentar</h3>
            @guest
                <p style="font-size:0.875rem;color:var(--muted);">
                    <a href="{{ route('login') }}?redirect=/detail/{{ $project->slug }}">Login</a> untuk menulis komentar.
                </p>
            @else
                <div class="form-group">
                    <label class="form-label" for="comment-body">Komentar</label>
                    <textarea id="comment-body" class="form-textarea" x-model="body" placeholder="Tulis komentar Anda..." rows="4"></textarea>
                </div>
                <button class="btn btn-primary" :disabled="submitting || body.trim().length === 0" @click="submit()" x-text="submitting ? 'Mengirim...' : 'Kirim Komentar'"></button>
                <template x-if="message">
                    <p class="form-message" x-text="message"></p>
                </template>
            @endguest
        </div>
    </div>
</div>
@endsection
