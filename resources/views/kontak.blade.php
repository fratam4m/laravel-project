@extends('layouts.app')

@section('content')
<h2 style="margin-bottom: 20px; text-align:center;">Kontak</h2>
<div class="contact">
    <form>
        <input type="text" placeholder="Nama Anda" required>
        <input type="email" placeholder="Email" required>
        <textarea rows="5" placeholder="Pesan Anda" required></textarea>
        <button type="submit">Kirim</button>
    </form>
    <div style="margin-top:20px; text-align:center;">
        <p>Atau hubungi langsung:</p>
        <a href="https://wa.me/083142363350" target="_blank" class="btn-primary">💬 WhatsApp</a>
        <a href="mailto:email@domain.com" class="btn-primary">📧 Email</a>
    </div>
</div>
@endsection
