@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="profile-avatar-home">
        <img src="{{ asset('images/TM.png') }}" 
             alt="Foto Profil Mendra Gusman Pratama">
    </div>

    <h2>Selamat Datang di Portofolio Saya.</h2>
    <p>Halo, saya Mendra Gusman Pratama. Saya seorang mahasiswa UNSIQ yang bersemangat dalam pengembangan web. Jelajahi proyek-proyek saya dan kenali lebih jauh tentang perjalanan saya di dunia digital.</p>
</section>
@endsection