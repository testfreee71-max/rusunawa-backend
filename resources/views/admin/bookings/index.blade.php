@extends('admin.layouts.app')
@section('content')
@php
$labels = ['waiting'=>'Menunggu','processing'=>'Diproses','approved'=>'Disetujui','cancelled'=>'Dibatalkan'];
@endphp
<div class="page-intro"><div><p class="eyebrow">ADMIN / PENGAJUAN BOOKING</p><h1>Pengajuan Booking</h1><p>Kelola pengajuan hunian mahasiswa SiRUNA UBBG.</p></div></div>
<section class="dashboard-panel">
<div class="panel-heading bv-toolbar"><div><h2>Daftar pengajuan</h2><p>{{ $bookings->total() }} pengajuan ditemukan</p></div>
<form method="GET" class="bv-filter"><input name="search" value="{{ request('search') }}" placeholder="Cari mahasiswa, NIM atau kamar..." aria-label="Cari pengajuan"><select name="status" aria-label="Filter status"><option value="">Semua Status</option>@foreach($labels as $key=>$label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach</select><button class="bv-btn bv-primary">Cari</button><a class="bv-btn bv-soft" href="{{ route('admin.bookings.index') }}">Reset</a></form></div>
<div class="table-scroll"><table class="dashboard-table bv-table"><thead><tr><th>ID</th><th>Mahasiswa</th><th>Kamar</th><th>Tanggal Pengajuan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($bookings as $booking)
<tr><td><b>#{{ $booking->id }}</b></td><td><div class="bv-person"><span class="bv-avatar">{{ mb_strtoupper(mb_substr($booking->user?->name ?? '?',0,1)) }}</span><div><b>{{ $booking->user?->name ?? '-' }}</b><small>{{ $booking->user?->nim ?? '-' }}</small></div></div></td><td><b>{{ $booking->room?->name ?? '-' }}</b><small>{{ $booking->room?->building ?? '-' }}</small></td><td>{{ $booking->submitted_at?->timezone('Asia/Jakarta')->format('d/m/Y') }}</td><td><span class="status-tag status-{{ $booking->status }}">{{ $labels[$booking->status] ?? $booking->status }}</span></td><td><a class="bv-btn bv-soft" href="{{ route('admin.bookings.show',$booking) }}">Detail <i data-lucide="arrow-up-right"></i></a></td></tr>
@empty<tr><td colspan="6" class="bv-empty">Pengajuan booking tidak ditemukan.</td></tr>@endforelse
</tbody></table></div><div class="bv-pagination">{{ $bookings->links('admin.components.pagination') }}</div></section>
@endsection