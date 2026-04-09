@extends('layouts.user')

@push('styles')
<style>
  /* ── Page Hero ── */
  .about-hero {
    position: relative;
    height: 340px;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .about-hero-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(10,40,25,0.75) 0%, rgba(10,40,25,0.45) 100%);
  }
  .about-hero-content {
    position: relative;
    text-align: center;
    color: #fff;
  }
  .about-hero-content .eyebrow {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    color: #5DCAA5;
    display: block;
    margin-bottom: 0.6rem;
  }
  .about-hero-content h1 {
    font-family: 'Lora', serif;
    font-size: clamp(1.8rem, 4vw, 2.6rem);
    font-weight: 600;
    margin: 0;
    line-height: 1.2;
  }

  /* ── Layout ── */
  .about-section { padding: 5rem 0; }

  /* ── Image block ── */
  .about-img-wrap {
    position: relative;
    border-radius: 18px;
    overflow: hidden;
    height: 100%;
    min-height: 380px;
  }
  .about-img-wrap img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
  }
  .about-img-badge {
    position: absolute;
    bottom: 20px; left: 20px;
    background: rgba(10,40,25,0.82);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(93,202,165,0.3);
    border-radius: 12px;
    padding: 0.75rem 1.1rem;
    color: #fff;
  }
  .about-img-badge strong {
    display: block;
    font-size: 1.3rem;
    font-weight: 600;
    color: #5DCAA5;
    line-height: 1;
  }
  .about-img-badge span {
    font-size: 0.75rem;
    color: rgba(255,255,255,0.6);
  }

  /* ── Text side ── */
  .about-text { padding-left: 2rem; }
  @media (max-width: 767px) { .about-text { padding-left: 0; margin-top: 2rem; } }

  .section-label {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #1D9E75;
    display: block;
    margin-bottom: 0.5rem;
  }
  .section-title {
    font-family: 'Lora', serif;
    font-size: 1.85rem;
    font-weight: 600;
    color: #111827;
    margin-bottom: 1rem;
    line-height: 1.3;
  }
  .about-lead {
    font-size: 0.95rem;
    color: #4b5563;
    line-height: 1.8;
    margin-bottom: 2rem;
  }

  /* ── Info blocks ── */
  .info-block { margin-bottom: 1.5rem; }
  .info-block-title {
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 0.65rem;
  }
  .check-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.45rem; }
  .check-list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 0.9rem;
    color: #374151;
    line-height: 1.5;
  }
  .check-icon {
    width: 18px; height: 18px;
    border-radius: 50%;
    background: #E1F5EE;
    color: #0F6E56;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px;
    font-weight: 700;
    flex-shrink: 0;
    margin-top: 1px;
  }

  /* ── Ashnaf cards ── */
  .ashnaf-section {
    background: #f9fafb;
    padding: 5rem 0;
  }
  .ashnaf-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 14px;
    margin-top: 2.5rem;
  }
  .ashnaf-card {
    background: #fff;
    border: 1px solid #f0f0f0;
    border-radius: 14px;
    padding: 1.25rem 1rem;
    text-align: center;
    transition: transform 0.22s ease, border-color 0.22s ease;
  }
  .ashnaf-card:hover {
    transform: translateY(-5px);
    border-color: #5DCAA5;
  }
  .ashnaf-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px; height: 40px;
    border-radius: 50%;
    background: #E1F5EE;
    color: #0F6E56;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
  }
  .ashnaf-name {
    font-size: 0.9rem;
    font-weight: 600;
    color: #111827;
    margin-bottom: 0.3rem;
  }
  .ashnaf-desc {
    font-size: 0.78rem;
    color: #9ca3af;
    line-height: 1.45;
    margin: 0;
  }

  /* ── Ayat block ── */
  .ayat-block {
    background: #0a1a14;
    border-left: 3px solid #1D9E75;
    border-radius: 12px;
    padding: 1.5rem 1.75rem;
    margin-top: 2.5rem;
  }
  .ayat-arabic {
    font-size: 1.1rem;
    color: #5DCAA5;
    text-align: right;
    direction: rtl;
    margin-bottom: 0.6rem;
    line-height: 1.9;
  }
  .ayat-terjemah {
    font-size: 0.85rem;
    color: rgba(255,255,255,0.6);
    font-style: italic;
    margin: 0;
  }
  .ayat-source {
    font-size: 0.75rem;
    color: #1D9E75;
    margin-top: 0.5rem;
    margin-bottom: 0;
  }
</style>
@endpush

@section('content')

{{-- ══════════════════════════════
     HERO
══════════════════════════════ --}}
<div class="about-hero"
     style="background-image: url('{{ asset('user/images/zakat.jpg') }}');">
  <div class="about-hero-overlay"></div>
  <div class="about-hero-content">
    <span class="eyebrow">Edukasi Zakat</span>
    <h1>Tentang Zakat</h1>
  </div>
</div>

{{-- ══════════════════════════════
     ABOUT ZAKAT
══════════════════════════════ --}}
<section class="about-section">
  <div class="container">
    <div class="row align-items-center">

      {{-- Gambar --}}
      <div class="col-md-5">
        <div class="about-img-wrap">
          <img src="{{ asset('user/images/zakat1.jpg') }}" alt="Tentang Zakat">
          <div class="about-img-badge">
            <strong>1.445 H</strong>
            <span>Ramadan Mubarak</span>
          </div>
        </div>
      </div>

      {{-- Teks --}}
      <div class="col-md-7">
        <div class="about-text">
          <span class="section-label">Pilar Islam Ketiga</span>
          <h2 class="section-title">Apa itu Zakat?</h2>
          <p class="about-lead">
            <strong>Zakat</strong> adalah kewajiban bagi setiap Muslim yang mampu untuk mengeluarkan 
            sebagian hartanya sesuai ketentuan syariat. Zakat berfungsi sebagai sarana pembersih harta, 
            solidaritas sosial, dan pemerataan kesejahteraan umat.
          </p>

          <div class="info-block">
            <p class="info-block-title">Jenis Zakat</p>
            <ul class="check-list">
              <li>
                <span class="check-icon">✓</span>
                <div><strong>Zakat Fitrah</strong> — diwajibkan atas setiap jiwa Muslim menjelang Idul Fitri</div>
              </li>
              <li>
                <span class="check-icon">✓</span>
                <div><strong>Zakat Mal</strong> — zakat atas harta yang telah mencapai nisab dan haul</div>
              </li>
            </ul>
          </div>

          <div class="info-block">
            <p class="info-block-title">Manfaat Zakat</p>
            <ul class="check-list">
              <li><span class="check-icon">✓</span> Membersihkan harta &amp; jiwa dari sifat kikir</li>
              <li><span class="check-icon">✓</span> Mengurangi kesenjangan sosial di masyarakat</li>
              <li><span class="check-icon">✓</span> Meningkatkan keberkahan dan ketenangan hidup</li>
            </ul>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- ══════════════════════════════
     8 ASHNAF
══════════════════════════════ --}}
<section class="ashnaf-section">
  <div class="container">
    <div class="text-center">
      <span class="section-label">QS. At-Taubah: 60</span>
      <h2 class="section-title">8 Golongan Penerima Zakat</h2>
      <p style="font-size:0.93rem; color:#6b7280; max-width:520px; margin:0 auto;">
        Allah menetapkan 8 golongan yang berhak menerima zakat (Ashnaf) sebagaimana tercantum dalam Al-Qur'an.
      </p>
    </div>

    <div class="ashnaf-grid">
      @foreach([
        ['01','Fakir','Tidak memiliki harta dan penghasilan untuk kebutuhan dasar'],
        ['02','Miskin','Memiliki penghasilan namun masih kekurangan'],
        ['03','Amil','Pengelola &amp; pengumpul zakat'],
        ['04','Muallaf','Orang yang baru masuk Islam'],
        ['05','Riqab','Untuk memerdekakan budak/hamba sahaya'],
        ['06','Gharimin','Orang yang terlilit hutang halal'],
        ['07','Fi Sabilillah','Pejuang &amp; penegak agama Allah'],
        ['08','Ibnu Sabil','Musafir yang kehabisan bekal di perjalanan'],
      ] as $ashnaf)
      <div class="ashnaf-card">
        <div class="ashnaf-num">{{ $ashnaf[0] }}</div>
        <p class="ashnaf-name">{{ $ashnaf[1] }}</p>
        <p class="ashnaf-desc">{!! $ashnaf[2] !!}</p>
      </div>
      @endforeach
    </div>

    <div class="ayat-block">
      <p class="ayat-arabic">
        إِنَّمَا الصَّدَقَاتُ لِلْفُقَرَاءِ وَالْمَسَاكِينِ وَالْعَامِلِينَ عَلَيْهَا وَالْمُؤَلَّفَةِ قُلُوبُهُمْ وَفِي الرِّقَابِ وَالْغَارِمِينَ وَفِي سَبِيلِ اللَّهِ وَابْنِ السَّبِيلِ
      </p>
      <p class="ayat-terjemah">
        "Sesungguhnya zakat-zakat itu hanyalah untuk orang-orang fakir, orang-orang miskin, pengurus-pengurus zakat, para mu'allaf yang dibujuk hatinya, untuk (memerdekakan) budak, orang-orang yang berhutang, untuk jalan Allah dan untuk mereka yang sedang dalam perjalanan..."
      </p>
      <p class="ayat-source">— QS. At-Taubah: 60</p>
    </div>

  </div>
</section>

@endsection