@extends('admin.layouts.app')
@section('content')
<div class="page-intro"><div><p class="eyebrow">ADMIN / DATA MAHASISWA</p><h1>Detail Mahasiswa</h1><p>Informasi profil dan riwayat pengajuan hunian.</p></div><a class="student-secondary" href="{{ route('admin.students.index') }}">Kembali</a></div>
<section class="dashboard-panel student-panel"><div class="student-profile"><span class="student-avatar student-avatar-large">{{ mb_strtoupper(mb_substr($student->name,0,1)) }}</span><div><p class="eyebrow">PROFIL MAHASISWA</p><h2>{{ $student->name }}</h2><p>{{ $student->nim ?? '-' }} / {{ $student->study_program ?? '-' }}</p></div></div><div class="student-details"><h2>Informasi pribadi</h2><div class="student-grid">
@foreach(['name'=>'Nama Lengkap','nim'=>'NIM','email'=>'Email','phone'=>'Nomor HP','study_program'=>'Program Studi','gender'=>'Jenis Kelamin','address'=>'Alamat'] as $key=>$label)
<div><span>{{ $label }}</span><strong>{{ $student->$key ?: '-' }}</strong></div>
@endforeach
<div><span>Tanggal Lahir</span><strong>{{ $student->birth_date?->format('d/m/Y') ?? '-' }}</strong></div></div></div></section>
<section class="dashboard-panel student-panel"><div class="panel-heading"><div><h2>Riwayat Booking</h2><p>{{ $bookings->total() }} pengajuan tercatat</p></div></div><div class="table-scroll"><table class="dashboard-table student-table"><thead><tr><th>ID</th><th>Kamar</th><th>Tanggal Mulai</th><th>Tanggal Selesai</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($bookings as $booking)
<tr><td>#{{ $booking->id }}</td><td>{{ $booking->room?->name ?? '-' }}</td><td>{{ $booking->start_date?->format('d/m/Y') }}</td><td>{{ $booking->end_date?->format('d/m/Y') }}</td><td><span class="status-tag status-{{ $booking->status }}">{{ match($booking->status) {'waiting'=>'Menunggu','processing'=>'Diproses','approved'=>'Disetujui','cancelled'=>'Dibatalkan',default=>$booking->status} }}</span></td><td><a class="student-secondary" href="{{ route('admin.bookings.show',$booking) }}">Detail <i data-lucide="arrow-up-right"></i></a></td></tr>
@empty
<tr><td colspan="6" class="student-empty">Belum ada riwayat booking.</td></tr>
@endforelse
</tbody></table></div><div class="student-pagination">{{ $bookings->links('admin.components.pagination') }}</div></section>
@endsection