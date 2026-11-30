@extends('admin.layouts.app')
@section('content')
<div class="page-intro"><div><p class="eyebrow">ADMIN / DATA PENGHUNI</p><h1>Data Penghuni</h1><p>Kelola kedatangan, kepulangan dan riwayat hunian mahasiswa.</p></div></div>
@if(session('success'))<div class="fm-alert fm-green" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="fm-alert fm-red" role="alert">{{ $errors->first() }}</div>@endif
<section class="dashboard-panel fm-section">
<div class="panel-heading"><div><h2>Booking siap check-in</h2><p>{{ $eligible->total() }} pengajuan memasuki periode tinggal</p></div><span class="fm-icon"><i data-lucide="calendar-check"></i></span></div>
<div class="table-scroll"><table class="dashboard-table fm-table"><thead><tr><th>Mahasiswa</th><th>Kamar</th><th>Periode tinggal</th><th>Aksi</th></tr></thead><tbody>
@forelse($eligible as $b)
<tr><td><div class="fm-person"><span class="fm-avatar">{{ mb_strtoupper(mb_substr($b->user?->name ?? 'M',0,1)) }}</span><div><b>{{ $b->user?->name ?? '-' }}</b><small>Booking #{{ $b->id }}</small></div></div></td><td><b>{{ $b->room?->name ?? $b->room_id }}</b><small>{{ $b->room?->building }}</small></td><td>{{ $b->start_date?->format('d/m/Y') }} - {{ $b->end_date?->format('d/m/Y') }}</td><td><form method="POST" action="{{ route('admin.occupancies.checkIn',$b) }}" onsubmit="return confirm('Konfirmasi check-in penghuni?')">@csrf<button class="fm-btn fm-blue" type="submit">Check-in</button></form></td></tr>
@empty<tr><td colspan="4"><div class="fm-empty"><span class="fm-icon"><i data-lucide="calendar-days"></i></span><b>Tidak ada booking siap check-in</b><p>Pengajuan akan muncul ketika memasuki periode tinggal.</p></div></td></tr>@endforelse
</tbody></table></div><div class="fm-pagination">{{ $eligible->appends(request()->except('eligible_page'))->links('admin.components.pagination') }}</div>
</section>
<section class="dashboard-panel fm-section"><div class="panel-heading"><div><h2>Penghuni dan riwayat</h2><p>{{ $occupancies->total() }} catatan hunian</p></div><span class="fm-icon"><i data-lucide="users"></i></span></div>
<div class="table-scroll"><table class="dashboard-table fm-table"><thead><tr><th>Mahasiswa</th><th>Kamar</th><th>Check-in</th><th>Check-out</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($occupancies as $o)
<tr><td><div class="fm-person"><span class="fm-avatar">{{ mb_strtoupper(mb_substr($o->booking->user?->name ?? 'M',0,1)) }}</span><div><b>{{ $o->booking->user?->name ?? '-' }}</b><small>Booking #{{ $o->booking_id }}</small></div></div></td><td>{{ $o->booking->room_id }}</td><td>{{ $o->checked_in_at->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}<small>WIB</small></td><td>{{ $o->checked_out_at?->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-' }}</td><td><span class="status-tag {{ $o->checked_out_at ? '' : 'status-approved' }}">{{ $o->checked_out_at ? 'Selesai' : 'Menghuni' }}</span></td><td>@if(!$o->checked_out_at)<form method="POST" action="{{ route('admin.occupancies.checkOut',$o) }}" onsubmit="return confirm('Konfirmasi check-out penghuni?')">@csrf @method('PATCH')<button type="submit" class="fm-btn fm-orange">Check-out</button></form>@else<span class="fm-muted">Selesai</span>@endif</td></tr>
@empty<tr><td colspan="6"><div class="fm-empty"><span class="fm-icon"><i data-lucide="users"></i></span><b>Belum ada penghuni</b><p>Riwayat check-in dan check-out akan ditampilkan di sini.</p></div></td></tr>@endforelse
</tbody></table></div><div class="fm-pagination">{{ $occupancies->appends(request()->except('page'))->links('admin.components.pagination') }}</div></section>
@endsection