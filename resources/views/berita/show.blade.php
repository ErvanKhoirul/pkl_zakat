@extends('layouts.user')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Lora:ital@0;1&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --ink: #0f0e0d;
        --ink-soft: #3a3835;
        --ink-muted: #7a7670;
        --paper: #faf8f5;
        --paper-warm: #f2ede6;
        --accent: #c0392b;
        --accent-light: #fdf0ee;
        --rule: #e2ddd6;
        --gold: #b5862a;
    }

    body {
        background-color: var(--paper);
        color: var(--ink);
    }

    /* ─── Hero ─────────────────────────────────────────── */
    .article-hero {
        position: relative;
        background: var(--ink);
        overflow: hidden;
        min-height: 520px;
        display: flex;
        align-items: flex-end;
    }

    .article-hero__bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.45;
        transition: transform 8s ease;
    }

    .article-hero:hover .article-hero__bg {
        transform: scale(1.03);
    }

    .article-hero__overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to top,
            rgba(10, 9, 8, 0.92) 0%,
            rgba(10, 9, 8, 0.55) 50%,
            rgba(10, 9, 8, 0.15) 100%
        );
    }

    .article-hero__content {
        position: relative;
        z-index: 2;
        padding: 3rem 0 2.5rem;
        width: 100%;
    }

    .article-category-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--accent);
        color: #fff;
        font-family: 'Inter', sans-serif;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 5px 14px;
        border-radius: 2px;
        margin-bottom: 1.25rem;
        text-decoration: none;
    }

    .article-hero__title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 900;
        line-height: 1.1;
        color: #fff;
        margin-bottom: 1.5rem;
        letter-spacing: -0.02em;
        text-shadow: 0 2px 20px rgba(0,0,0,0.4);
    }

    /* ─── Meta bar ──────────────────────────────────────── */
    .article-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
        padding: 1rem 0;
        border-top: 1px solid var(--rule);
        border-bottom: 1px solid var(--rule);
        margin-bottom: 2.5rem;
    }

    .meta-author {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .meta-author__avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--paper-warm);
        border: 2px solid var(--rule);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--ink-soft);
    }

    .meta-author__name {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--ink);
        display: block;
        line-height: 1.2;
    }

    .meta-author__role {
        font-family: 'Inter', sans-serif;
        font-size: 0.75rem;
        color: var(--ink-muted);
    }

    .meta-divider {
        width: 1px;
        height: 30px;
        background: var(--rule);
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        color: var(--ink-muted);
    }

    .meta-item svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        color: var(--accent);
    }

    /* ─── Layout ────────────────────────────────────────── */
    .article-layout {
        display: grid;
        grid-template-columns: 1fr 280px;
        gap: 3rem;
        align-items: start;
    }

    @media (max-width: 768px) {
        .article-layout {
            grid-template-columns: 1fr;
        }
        .article-sidebar {
            order: 3;
        }
    }

    /* ─── Body content ──────────────────────────────────── */
    .article-lead {
        font-family: 'Lora', Georgia, serif;
        font-size: 1.2rem;
        line-height: 1.75;
        color: var(--ink-soft);
        font-style: italic;
        padding: 1.25rem 1.5rem;
        border-left: 4px solid var(--accent);
        background: var(--accent-light);
        border-radius: 0 6px 6px 0;
        margin-bottom: 2rem;
    }

    .article-body {
        font-family: 'Lora', Georgia, serif;
        font-size: 1.05rem;
        line-height: 1.85;
        color: var(--ink-soft);
    }

    .article-body p {
        margin-bottom: 1.5rem;
    }

    .article-body p:first-child::first-letter {
        font-family: 'Playfair Display', serif;
        font-size: 4.5rem;
        font-weight: 900;
        float: left;
        line-height: 0.75;
        margin: 0.05em 0.12em 0 0;
        color: var(--accent);
    }

    .article-body h2,
    .article-body h3 {
        font-family: 'Playfair Display', serif;
        color: var(--ink);
        margin: 2.5rem 0 1rem;
        letter-spacing: -0.01em;
    }

    .article-body blockquote {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 1.3rem;
        color: var(--ink-soft);
        border-left: 5px solid var(--gold);
        padding: 1rem 1.5rem;
        margin: 2rem 0;
        position: relative;
    }

    .article-body blockquote::before {
        content: '\201C';
        font-size: 5rem;
        color: var(--gold);
        opacity: 0.3;
        position: absolute;
        top: -1rem;
        left: 0.5rem;
        line-height: 1;
    }

    /* ─── In-article video ──────────────────────────────── */
    .video-wrapper {
        display: flex;
        justify-content: center;
        margin-bottom: 2rem;
    }

    .video-wrapper video {
        width: 100%;
        max-width: 420px;
        display: block;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    .video-caption {
        font-family: 'Inter', sans-serif;
        font-size: 0.78rem;
        color: var(--ink-muted);
        text-align: center;
        margin-top: 0.5rem;
        margin-bottom: 2rem;
    }

    /* ─── Article rule ──────────────────────────────────── */
    .article-rule {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin: 2.5rem 0;
        color: var(--ink-muted);
        font-family: 'Inter', sans-serif;
        font-size: 0.7rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .article-rule::before,
    .article-rule::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--rule);
    }

    /* ─── Sidebar ───────────────────────────────────────── */
    .article-sidebar {
        position: sticky;
        top: 2rem;
    }

    .sidebar-card {
        background: #fff;
        border: 1px solid var(--rule);
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .sidebar-card__header {
        background: var(--ink);
        color: #fff;
        font-family: 'Inter', sans-serif;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 10px 16px;
    }

    .sidebar-card__body {
        padding: 1rem;
    }

    .share-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        background: transparent;
        border: 1px solid var(--rule);
        border-radius: 6px;
        padding: 9px 14px;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        font-weight: 500;
        color: var(--ink-soft);
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        margin-bottom: 8px;
    }

    .share-btn:hover {
        background: var(--paper-warm);
        border-color: var(--ink-muted);
        color: var(--ink);
    }

    .share-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .reading-progress {
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        background: var(--accent);
        z-index: 9999;
        width: 0%;
        transition: width 0.1s linear;
    }

    /* ─── Back button ───────────────────────────────────── */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--ink-soft);
        text-decoration: none;
        padding: 10px 20px;
        border: 1.5px solid var(--rule);
        border-radius: 6px;
        background: #fff;
        transition: all 0.2s;
        letter-spacing: 0.02em;
    }

    .btn-back:hover {
        background: var(--ink);
        color: #fff;
        border-color: var(--ink);
        gap: 12px;
    }

    .btn-back svg {
        width: 15px;
        height: 15px;
        transition: transform 0.2s;
    }

    .btn-back:hover svg {
        transform: translateX(-3px);
    }

    /* ─── Footer strip ──────────────────────────────────── */
    .article-footer {
        border-top: 2px solid var(--ink);
        padding-top: 2rem;
        margin-top: 3rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }

    /* ─── Animations ────────────────────────────────────── */
    .fade-up {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeUp 0.7s ease forwards;
    }

    .fade-up:nth-child(2) { animation-delay: 0.1s; }
    .fade-up:nth-child(3) { animation-delay: 0.2s; }
    .fade-up:nth-child(4) { animation-delay: 0.3s; }

    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@section('content')

{{-- Reading Progress Bar --}}
<div class="reading-progress" id="readingProgress"></div>

{{-- ── Hero Section ─────────────────────────────────────── --}}
@if($berita->gambar)
<div class="article-hero">
    <img
        src="{{ asset('storage/foto_berita/'.$berita->gambar) }}"
        alt="{{ $berita->judul }}"
        class="article-hero__bg"
    >
    <div class="article-hero__overlay"></div>
    <div class="article-hero__content">
        <div class="container">
            <span class="article-category-badge">
                <svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                Berita
            </span>
            <h1 class="article-hero__title fade-up">{{ $berita->judul }}</h1>
        </div>
    </div>
</div>
@else
{{-- No image: text-only header --}}
<div style="background: var(--ink); padding: 4rem 0 3rem;">
    <div class="container">
        <span class="article-category-badge">
            <svg width="8" height="8" viewBox="0 0 8 8" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
            Berita
        </span>
        <h1 class="article-hero__title fade-up">{{ $berita->judul }}</h1>
    </div>
</div>
@endif

{{-- ── Main Content ─────────────────────────────────────── --}}
<div class="container my-5">

    {{-- Meta Bar --}}
    <div class="article-meta fade-up">
        <div class="meta-author">
            <div class="meta-author__avatar">
                {{ strtoupper(substr($berita->penulis ?? 'A', 0, 1)) }}
            </div>
            <div>
                <span class="meta-author__name">{{ $berita->penulis ?? 'Admin Redaksi' }}</span>
                <span class="meta-author__role">Penulis</span>
            </div>
        </div>

        <div class="meta-divider d-none d-sm-block"></div>

        <div class="meta-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            {{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y') }}
        </div>

        <div class="meta-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
            {{ ceil(str_word_count(strip_tags($berita->isi)) / 200) }} menit baca
        </div>
    </div>

    {{-- Article + Sidebar --}}
    <div class="article-layout">

        {{-- Main Column --}}
        <main id="articleBody">

            {{-- Video --}}
            @if($berita->video)
            <div class="video-wrapper fade-up">
                <video controls preload="metadata">
                    <source src="{{ asset('storage/video_berita/'.$berita->video) }}" type="video/mp4">
                    Browser Anda tidak mendukung pemutar video.
                </video>
            </div>
            <p class="video-caption">&#9654; Video terkait artikel ini</p>
            @endif

            {{-- Article Body --}}
            <div class="article-body fade-up">
                {!! $berita->isi !!}
            </div>

            <div class="article-rule">selesai</div>

            {{-- Footer --}}
            <div class="article-footer">
                <a href="{{ route('front.index') }}" class="btn-back">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"/>
                    </svg>
                    Kembali ke Beranda
                </a>

                <div class="meta-item" style="font-size: 0.78rem;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px;color:var(--accent)">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                    Terima kasih sudah membaca
                </div>
            </div>

        </main>

        {{-- Sidebar --}}
        <aside class="article-sidebar">

            {{-- Share Box --}}
            <div class="sidebar-card">
                <div class="sidebar-card__header">Bagikan Artikel</div>
                <div class="sidebar-card__body">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                       target="_blank" class="share-btn">
                        <svg viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($berita->judul) }}"
                       target="_blank" class="share-btn">
                        <svg viewBox="0 0 24 24" fill="#000"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        X (Twitter)
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($berita->judul . ' ' . request()->url()) }}"
                       target="_blank" class="share-btn">
                        <svg viewBox="0 0 24 24" fill="#25D366"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp
                    </a>
                    <button onclick="copyLink()" class="share-btn" id="copyBtn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                        </svg>
                        Salin Tautan
                    </button>
                </div>
            </div>

            {{-- Article Info --}}
            <div class="sidebar-card">
                <div class="sidebar-card__header">Info Artikel</div>
                <div class="sidebar-card__body">
                    <table style="width:100%; font-family:'Inter',sans-serif; font-size:0.8rem; border-collapse:collapse;">
                        <tr>
                            <td style="color:var(--ink-muted); padding:6px 0; vertical-align:top; width:45%;">Penulis</td>
                            <td style="color:var(--ink); font-weight:500; padding:6px 0;">{{ $berita->penulis ?? 'Admin' }}</td>
                        </tr>
                        <tr style="border-top:1px solid var(--rule)">
                            <td style="color:var(--ink-muted); padding:6px 0; vertical-align:top;">Tanggal</td>
                            <td style="color:var(--ink); padding:6px 0;">{{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y') }}</td>
                        </tr>
                        <tr style="border-top:1px solid var(--rule)">
                            <td style="color:var(--ink-muted); padding:6px 0; vertical-align:top;">Kategori</td>
                            <td style="padding:6px 0;">
                                <span style="background:var(--accent-light); color:var(--accent); font-size:0.72rem; font-weight:600; padding:2px 10px; border-radius:20px;">Berita</span>
                            </td>
                        </tr>
                        <tr style="border-top:1px solid var(--rule)">
                            <td style="color:var(--ink-muted); padding:6px 0; vertical-align:top;">Estimasi</td>
                            <td style="color:var(--ink); padding:6px 0;">{{ ceil(str_word_count(strip_tags($berita->isi)) / 200) }} menit baca</td>
                        </tr>
                    </table>
                </div>
            </div>

        </aside>
    </div>
</div>

@push('scripts')
<script>
    // Reading progress bar
    window.addEventListener('scroll', function () {
        const article = document.getElementById('articleBody');
        const bar = document.getElementById('readingProgress');
        if (!article || !bar) return;
        const rect = article.getBoundingClientRect();
        const total = article.offsetHeight - window.innerHeight;
        const scrolled = -rect.top;
        const pct = Math.min(Math.max(scrolled / total * 100, 0), 100);
        bar.style.width = pct + '%';
    });

    // Copy link
    function copyLink() {
        navigator.clipboard.writeText(window.location.href).then(function () {
            const btn = document.getElementById('copyBtn');
            const originalText = btn.innerHTML;
            btn.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px;color:#27ae60">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                Tautan disalin!
            `;
            btn.style.borderColor = '#27ae60';
            btn.style.color = '#27ae60';
            setTimeout(function () {
                btn.innerHTML = originalText;
                btn.style.borderColor = '';
                btn.style.color = '';
            }, 2000);
        });
    }
</script>
@endpush

@endsection