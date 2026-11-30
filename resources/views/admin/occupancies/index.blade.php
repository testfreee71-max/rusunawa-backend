@extends('admin.layouts.app')
@section('content')
<h1 class="text-3xl font-bold mb-6">Data Penghuni</h1>
@if(session('success'))<p class="bg-green-100 p-4 mb-4">{{ session('success') }}</p>@endif
@if($errors->any())<p class="bg-red-100 p-4 mb-4">{{ $errors->first() }}</p>@endif
<div class="bg-white rounded-xl p-6 mb-6"><h2 class="font-bold text-xl mb-4">Booking siap check-in</h2>
@forelse($eligible as $b)
<div class="flex justify-between items-center border-b py-3"><span>#{{ $b->id }} | {{ $b->user->name }} | {{ $b->room_id }}</span><form method="POST" action="{{ route('admin.occupancies.checkIn',$b) }}">@csrf<button class="bg-blue-600 text-white px-4 py-2 rounded">Check-in</button></form></div>
@empty<p>Tidak ada booking siap check-in.</p>@endforelse
{{ $eligible->links() }}</div>
<div class="bg-white rounded-xl p-6"><h2 class="font-bold text-xl mb-4">Penghuni dan riwayat</h2>
@forelse($occupancies as $o)
<div class="border-b py-4"><p class="font-semibold">{{ $o->booking->user->name }} | {{ $o->booking->room_id }}</p><p>Masuk: {{ $o->checked_in_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</p>
@if($o->checked_out_at)<p>Keluar: {{ $o->checked_out_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</p>@else<form method="POST" action="{{ route('admin.occupancies.checkOut',$o) }}">@csrf @method('PATCH')<button class="bg-orange-600 text-white px-4 py-2 rounded mt-2">Check-out</button></form>@endif</div>
@empty<p>Belum ada penghuni.</p>@endforelse
{{ $occupancies->links() }}</div>
@endsection