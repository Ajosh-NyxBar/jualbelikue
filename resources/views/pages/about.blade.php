@extends('layouts.app')

@section('title', "Tentang Kami - Patisserie d'Artiste")

@section('content')
{{-- Hero About --}}
<section style="background: linear-gradient(135deg, #f5dfe0, #edd5c0, #e8c8b0); padding: 60px 0;">
    <div class="container text-center">
        <h1 style="font-size: 2.5rem; margin-bottom: 12px;">Tentang Kami</h1>
        <p style="font-size: 1rem; color: var(--color-text-light); max-width: 600px; margin: 0 auto;">Mengenal lebih dekat Patisserie d'Artiste — tempat di mana seni bertemu cita rasa.</p>
    </div>
</section>

<div class="container" style="padding: 60px 24px;">
    {{-- Story Section --}}
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center; margin-bottom: 60px;">
        <div>
            <h2 style="margin-bottom: 16px;">Kisah Kami</h2>
            <p style="color: var(--color-text-light); line-height: 1.8; margin-bottom: 16px;">
                Patisserie d'Artiste didirikan dengan satu visi sederhana: menciptakan kue yang bukan hanya lezat, tapi juga menjadi karya seni yang memukau. Setiap kreasi kami dibuat dengan bahan-bahan pilihan terbaik, teknik pastry Prancis yang telah teruji, dan sentuhan cinta di setiap prosesnya.
            </p>
            <p style="color: var(--color-text-light); line-height: 1.8; margin-bottom: 16px;">
                Kami percaya bahwa setiap momen spesial layak dirayakan dengan kue yang istimewa. Dari ulang tahun hingga pernikahan, dari sekedar hadiah manis hingga perayaan pencapaian — kami hadir untuk membuat momen Anda lebih berkesan.
            </p>
            <p style="color: var(--color-text-light); line-height: 1.8;">
                Dengan pengalaman bertahun-tahun di bidang patisserie, tim kami terus berinovasi menghadirkan kreasi-kreasi baru yang memanjakan lidah sekaligus memanjakan mata.
            </p>
        </div>
        <div style="background: var(--color-bg-alt); border-radius: var(--radius-xl); padding: 48px; text-align: center;">
            <div style="margin-bottom: 16px;"><i data-lucide="cake" style="width:64px;height:64px;color:var(--color-primary);"></i></div>
            <h3 style="color: var(--color-primary); margin-bottom: 8px;">Handcrafted with Love</h3>
            <p style="color: var(--color-text-muted); font-size: 0.9rem;">Setiap kue dibuat dengan tangan oleh pâtissier berpengalaman</p>
        </div>
    </div>

    {{-- Values --}}
    <div style="text-align: center; margin-bottom: 40px;">
        <h2 style="margin-bottom: 8px;">Nilai-Nilai Kami</h2>
        <p style="color: var(--color-text-muted);">Yang membuat kami berbeda dari yang lain</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; margin-bottom: 60px;">
        <div style="background: var(--color-surface); padding: 32px; border-radius: var(--radius-lg); text-align: center; box-shadow: var(--shadow-sm);">
            <div style="margin-bottom: 16px;"><i data-lucide="sparkles" style="width:40px;height:40px;color:var(--color-primary);"></i></div>
            <h4 style="margin-bottom: 8px;">Kualitas Premium</h4>
            <p style="color: var(--color-text-light); font-size: 0.88rem; line-height: 1.7;">Kami hanya menggunakan bahan-bahan terbaik dan berkualitas tinggi untuk setiap produk kami.</p>
        </div>
        <div style="background: var(--color-surface); padding: 32px; border-radius: var(--radius-lg); text-align: center; box-shadow: var(--shadow-sm);">
            <div style="margin-bottom: 16px;"><i data-lucide="palette" style="width:40px;height:40px;color:var(--color-primary);"></i></div>
            <h4 style="margin-bottom: 8px;">Seni dalam Rasa</h4>
            <p style="color: var(--color-text-light); font-size: 0.88rem; line-height: 1.7;">Setiap kue adalah kanvas bagi kami. Kami memadukan estetika visual dengan rasa yang sempurna.</p>
        </div>
        <div style="background: var(--color-surface); padding: 32px; border-radius: var(--radius-lg); text-align: center; box-shadow: var(--shadow-sm);">
            <div style="margin-bottom: 16px;"><i data-lucide="heart" style="width:40px;height:40px;color:var(--color-primary);"></i></div>
            <h4 style="margin-bottom: 8px;">Dibuat dengan Cinta</h4>
            <p style="color: var(--color-text-light); font-size: 0.88rem; line-height: 1.7;">Setiap pesanan ditangani secara personal dengan perhatian dan dedikasi penuh.</p>
        </div>
    </div>

    {{-- CTA --}}
    <div style="background: linear-gradient(135deg, var(--color-secondary-light), var(--color-bg-alt)); border-radius: var(--radius-xl); padding: 48px; text-align: center;">
        <h2 style="margin-bottom: 12px;">Siap Memesan?</h2>
        <p style="color: var(--color-text-light); margin-bottom: 24px;">Jelajahi koleksi kue kami dan temukan yang sempurna untuk momen Anda.</p>
        <a href="{{ route('produk.index') }}" class="btn btn-primary btn-lg">Lihat Katalog <i data-lucide="arrow-right" style="width:14px;height:14px;display:inline-block;vertical-align:middle;margin-left:4px;"></i></a>
    </div>
</div>
@endsection
