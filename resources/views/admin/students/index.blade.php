@extends('admin.layouts.app')
@section('content')
<div class="page-intro"><div><p class="eyebrow">ADMIN / DATA MAHASISWA</p><h1>Data Mahasiswa</h1><p>Kelola informasi mahasiswa terdaftar di SiRUNA UBBG.</p></div></div>
<section class="dashboard-panel student-panel">
<div class="panel-heading student-toolbar"><div><h2>Daftar mahasiswa</h2><p>{{ $students->total() }} mahasiswa ditemukan</p></div><form method="GET" action="{{ route('admin.students.index') }}" class="student-search"><input name="search" value="{{ request('search') }}" placeholder="Cari nama, NIM, email atau prodi..." aria-label="Cari mahasiswa"><button class="student-primary" type="submit">Cari</button><a class="student-secondary" href="{{ route('admin.students.index') }}">Reset</a></form></div>
<div class="table-scroll"><table class="dashboard-table student-table"><thead><tr><th>Mahasiswa</th><th>NIM</th><th>Program Studi</th><th>Booking</th><th>Aksi</th></tr></thead><tbody>
@forelse($students as $student)
<tr><td><div class="student-identity"><span class="student-avatar">{{ mb_strtoupper(mb_substr($student->name,0,1)) }}</span><div><b>{{ $student->name }}</b><small>{{ $student->email }}</small></div></div></td><td>{{ $student->nim ?? '-' }}</td><td>{{ $student->study_program ?? '-' }}</td><td><span class="student-count">{{ $student->bookings_count }}</span></td><td><a class="student-secondary" href="{{ route('admin.students.show',$student) }}">Detail <i data-lucide="arrow-up-right"></i></a></td></tr>
@empty
<tr><td colspan="5" class="student-empty">Data mahasiswa tidak ditemukan.</td></tr>
@endforelse
</tbody></table></div><div class="student-pagination">{{ $students->links('admin.components.pagination') }}</div></section>
@endsection