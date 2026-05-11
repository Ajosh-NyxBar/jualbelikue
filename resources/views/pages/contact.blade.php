@extends('layouts.app')

@section('title', "Kontak Kami - Patisserie d'Artiste")

@section('content')
{{-- Hero Contact --}}
<section style="background: linear-gradient(135deg, #f5dfe0, #edd5c0, #e8c8b0); padding: 60px 0;">
    <div class="container text-center">
        <h1 style="font-size: 2.5rem; margin-bottom: 12px;">Hubungi Kami</h1>
        <p style="font-size: 1rem; color: var(--color-text-light); max-width: 600px; margin: 0 auto;">Punya pertanyaan atau ingin memesan? Jangan ragu untuk menghubungi kami.</p>
    </div>
</section>

<div class="container" style="padding: 60px 24px;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px;">
        {{-- Contact Info --}}
        <div>
            <h2 style="margin-bottom: 24px;">Informasi Kontak</h2>

            <div style="margin-bottom: 28px;">
                <div style="display: flex; align-items: flex-start; gap: 16px; margin-bottom: 24px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: var(--color-secondary-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0;"><i data-lucide="map-pin" style="width:20px;height:20px;"></i></div>
                    <div>
                        <h4 style="margin-bottom: 4px;">Alamat</h4>
                        <p style="color: var(--color-text-light); font-size: 0.9rem; line-height: 1.6;">Jl. Patisserie No. 123<br>Purwasari, Karawang<br>Jawa Barat 41373</p>
                    </div>
                </div>

                <div style="display: flex; align-items: flex-start; gap: 16px; margin-bottom: 24px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: var(--color-secondary-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0;"><i data-lucide="phone" style="width:20px;height:20px;"></i></div>
                    <div>
                        <h4 style="margin-bottom: 4px;">Telepon / WhatsApp</h4>
                        <p style="color: var(--color-text-light); font-size: 0.9rem;">0813-9817-0368</p>
                    </div>
                </div>

                <div style="display: flex; align-items: flex-start; gap: 16px; margin-bottom: 24px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: var(--color-secondary-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0;"><i data-lucide="mail" style="width:20px;height:20px;"></i></div>
                    <div>
                        <h4 style="margin-bottom: 4px;">Email</h4>
                        <p style="color: var(--color-text-light); font-size: 0.9rem;">info@patisserie-dartiste.com</p>
                    </div>
                </div>

                <div style="display: flex; align-items: flex-start; gap: 16px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: var(--color-secondary-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0;"><i data-lucide="clock" style="width:20px;height:20px;"></i></div>
                    <div>
                        <h4 style="margin-bottom: 4px;">Jam Operasional</h4>
                        <p style="color: var(--color-text-light); font-size: 0.9rem; line-height: 1.6;">
                            Senin - Sabtu: 08:00 - 20:00<br>
                            Minggu: 09:00 - 17:00
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Contact Form --}}
        <div>
            <div style="background: var(--color-surface); padding: 32px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <h3 style="margin-bottom: 20px;">Kirim Pesan</h3>

                <form id="contactForm">
                    <div class="form-group">
                        <label for="contact_nama">Nama Lengkap</label>
                        <input type="text" id="contact_nama" class="form-control" placeholder="Tuliskan nama Anda" required>
                    </div>

                    <div class="form-group">
                        <label for="contact_email">Email</label>
                        <input type="email" id="contact_email" class="form-control" placeholder="email@contoh.com" required>
                    </div>

                    <div class="form-group">
                        <label for="contact_subject">Subjek</label>
                        <input type="text" id="contact_subject" class="form-control" placeholder="Tentang apa pesan Anda?" required>
                    </div>

                    <div class="form-group">
                        <label for="contact_pesan">Pesan</label>
                        <textarea id="contact_pesan" class="form-control" rows="4" placeholder="Tulis pesan Anda di sini..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-block">Kirim Pesan <i data-lucide="send" style="width:14px;height:14px;display:inline-block;vertical-align:middle;margin-left:4px;"></i></button>
                </form>
            </div>
        </div>
    </div>

    {{-- Map Placeholder --}}
    <div style="margin-top: 48px; background: var(--color-bg-alt); border-radius: var(--radius-xl); padding: 60px; text-align: center;">
        <div style="margin-bottom: 12px;"><i data-lucide="map" style="width:48px;height:48px;color:var(--color-primary);"></i></div>
        <h3 style="margin-bottom: 8px;">Lokasi Kami</h3>
        <p style="color: var(--color-text-muted); font-size: 0.9rem;">Jl. Patisserie No. 123, Purwasari, Karawang, Jawa Barat</p>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        showModal('Pesan Terkirim', 'Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.', 'success');
        this.reset();
    });
</script>
@endpush
@endsection
