<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>SiRUNA | Hunian Mahasiswa UBBG</title><link rel="icon" href="{{ asset('images/siruna-icon.svg') }}">@vite('resources/js/public.js')</head>
<body class="public-site">
<header class="nav"><a class="brand" href="#home" aria-label="SiRUNA beranda"><img src="{{ asset('images/siruna-icon.svg') }}" alt="">SiRUNA</a><button class="mobile-menu" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="public-nav" onclick="var open=this.getAttribute('aria-expanded')!=='true';this.setAttribute('aria-expanded',String(open))"><span></span><span></span><span></span></button><nav id="public-nav" aria-label="Navigasi utama" onclick="if(event.target.closest('a'))this.previousElementSibling.setAttribute('aria-expanded','false')"><a href="#home" class="active">Tentang SiRUNA</a><a href="#fitur">Keunggulan</a><a href="#download">Aplikasi</a></nav></header>
<main>
<div class="sequence">
<section class="scene" id="home"><div class="panel hero"><img class="hero-photo" src="{{ asset('images/gedung_home.png') }}" alt="Gedung UBBG"><div class="shade"></div><div class="copy"><img class="hero-logo" src="{{ asset('images/siruna-icon.svg') }}" alt="SiRUNA"><h1><em>Hunian nyaman,</em><br>masa depan<br>lebih dekat.</h1><p>Sistem informasi hunian mahasiswa Universitas Bina Bangsa Getsempena.</p><a class="cta" href="#download">Kenali aplikasi <span>&#8599;</span></a></div></div></section>
<section class="scene" id="fitur"><div class="panel gallery"><div class="copy"><h2><em>Hunian</em><br>lebih dekat<br>dengan kampus.</h2><p>Temukan informasi kamar, fasilitas, dan periode tinggal melalui SiRUNA.</p></div><div class="mosaic" aria-hidden="true">@foreach(['campus.png','gedung_home.png','campus.png'] as $i=>$photo)<div class="strip strip-{{ $i }}">@for($j=0;$j<3;$j++)<div class="tile"><img src="{{ asset('images/'.($j%2 ? 'gedung_home.png' : $photo)) }}" alt=""><span>{{ ['Kampus UBBG','Hunian mahasiswa','SiRUNA'][$j] }}</span></div>@endfor</div>@endforeach</div></div></section>
<section class="scene" id="panduan"><div class="panel feature"><div class="copy"><h2>Pengajuan<br>lebih mudah.<br><em>Dalam genggaman.</em></h2><p>Cari kamar, ajukan hunian, dan pantau status pengajuan dalam satu aplikasi.</p></div><div class="device"><div class="screen"><b>SiRUNA</b><small>Pratinjau konsep aplikasi</small><img src="{{ asset('images/gedung_home.png') }}" alt="Kampus UBBG"><h3>Temukan hunianmu.</h3><div class="mock-row">Cari kamar</div><div class="mock-row">Ajukan booking</div><div class="mock-row">Pantau status</div></div></div></div></section>
</div>
<section class="download" id="download" aria-label="SiRUNA Mobile">
 <div class="download-art final-art" aria-hidden="true">
  <div class="final-orbit"></div>
  <div class="final-phone final-phone-back"><div class="final-screen"><span class="final-status">9:41</span><strong>Pengajuan</strong><img src="{{ asset('images/gedung_home.png') }}" alt=""><div class="final-room">Hunian mahasiswa</div><div class="final-row">Status pengajuan</div><div class="final-row">Riwayat booking</div><div class="final-row">Profil mahasiswa</div></div></div>
  <div class="final-phone final-phone-front"><div class="final-screen"><span class="final-status">9:41</span><strong>SiRUNA</strong><small>Temukan hunianmu</small><img src="{{ asset('images/gedung_home.png') }}" alt=""><div class="final-room">Hunian UBBG</div><img src="{{ asset('images/campus.png') }}" alt=""><div class="final-row">Lihat informasi kamar</div><div class="final-bottom">Beranda &nbsp; | &nbsp; Profil</div></div></div>
 </div>
 <div class="final-copy">
  <div class="final-point"><h3>Daftar dan lengkapi profil</h3><p>Gunakan akun mahasiswa untuk mengakses layanan.</p></div>
  <div class="final-point"><h3>Ajukan kamar secara digital</h3><p>Pilih kamar dan periode tinggal, lalu pantau pengajuan.</p></div>
  <div class="final-point"><h3>Download aplikasi Android</h3><p>APK akan tersedia setelah aplikasi dirilis.</p><span class="cta unavailable">Belum tersedia</span></div>
 </div>
</section>
</main><footer><b>SiRUNA UBBG</b><span>Sistem Informasi RUSUNAWA</span><a href="{{ route('admin.login') }}">Administrator &#8599;</a></footer></body></html>