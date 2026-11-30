@extends('admin.layouts.app')
@section('title','Notifikasi')
@section('content')
<div class="page-intro fm-notice-intro"><div><p class="eyebrow">ADMIN / NOTIFIKASI</p><h1>Notifikasi</h1><p>Pantau aktivitas terbaru di SiRUNA UBBG.</p></div><form method="POST" action="{{ route('admin.notifications.readAll') }}">@csrf @method('PATCH')<button class="fm-btn fm-blue" type="submit" @disabled(!$unread)>Tandai semua dibaca</button></form></div>
@if(session('success'))<div class="fm-alert fm-green" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="fm-alert fm-red" role="alert">{{ $errors->first() }}</div>@endif
<section class="dashboard-panel fm-section"><div class="panel-heading"><div><h2>Aktivitas terbaru</h2><p>{{ $unread }} notifikasi belum dibaca</p></div><span class="fm-icon"><i data-lucide="bell"></i></span></div>
<div class="fm-notices">
@forelse($notifications as $notification)
@php
$icon = match(true) { str_contains(strtolower($notification->title),'mahasiswa') => 'graduation-cap', str_contains(strtolower($notification->title),'batal') => 'circle-x', str_contains(strtolower($notification->title),'booking') => 'clipboard-list', default => 'bell' };
@endphp
<article class="fm-notice {{ $notification->is_read ? '' : 'fm-unread' }}"><span class="fm-icon"><i data-lucide="{{ $icon }}"></i></span><div class="fm-notice-body"><div class="fm-notice-title"><b>{{ $notification->title }}</b>@unless($notification->is_read)<span class="fm-new">Baru</span>@endunless</div><p>{{ $notification->message }}</p><small>{{ $notification->created_at?->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</small><form class="fm-actions" method="POST" action="{{ route('admin.notifications.read',$notification->id) }}">@csrf @method('PATCH')@unless($notification->is_read)<button class="fm-btn fm-soft" type="submit">Tandai dibaca</button>@endunless @if($notification->action_url)<button class="fm-btn fm-soft" type="submit" name="open" value="1">Buka detail <i data-lucide="arrow-up-right"></i></button>@endif</form></div></article>
@empty<div class="fm-empty"><span class="fm-icon"><i data-lucide="bell"></i></span><b>Belum ada notifikasi</b><p>Aktivitas baru akan muncul di sini.</p></div>@endforelse
</div><div class="fm-pagination">{{ $notifications->links('admin.components.pagination') }}</div></section>
@endsection