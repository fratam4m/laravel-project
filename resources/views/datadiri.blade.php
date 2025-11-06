@extends('layouts.app')

@section('title', 'Data Diri')

@section('content')
<section class="profile">
    <h2>My Portofolio</h2>
    
    <img src="{{ asset('images/TM.png') }}" class="profile-pic mb-6"
        alt="Foto Profil">

    <h3>Mendra Gusman Pratama</h3>
    
    <p class="summary-text">
        Saya adalah mahasiswa semester 5 dari Universitas Sains Al-Qur'an (UNSIQ), 
        saya mengambil prodi teknik informatika. 
        Saya memiliki semangat tinggi dalam membangun solusi digital yang efisien dan 
        mampu memecahkan masalah nyata.
    </p>

    <div class="profile-detail-container">
        <div class="detail-card">
            <h4><i class="fas fa-graduation-cap"></i> Pendidikan</h4>
            <ul>
                <li>Institusi: UNSIQ Jawa Tengah di Wonosobo</li>
                <li>Fakultas: Fakultas Teknik dan Ilmu Komputer</li>
                <li>Jurusan: Teknik Informatika</li>
                <li>Semester: 5 (Tingkat Awal)</li>
                <li>TTL: Wonosobo, 31 Mei 2004</li>
                <li>Alamat: Kaliwaru RT 01/RW 02 Leksono, Wonosobo, Jawa Tengah</li>

            </ul>
        </div>

        <div class="detail-card">
            <h4><i class="fas fa-code"></i> Keahlian Teknis</h4>
            <ul class="skills-list">
                <li>Masih belajar Laravel & PHP</li>
                <li>specialis jungler</li>
                
            </ul>
        </div>
    </div>
    
    <p class="summary-text" style="margin-top: 30px;">
        Di luar kegiatan akademik, saya juga hobi mendaki gunung dan bermain game 
        
    </p>
</section>
@endsection