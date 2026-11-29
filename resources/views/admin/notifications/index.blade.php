@extends('admin.layouts.app')
@section('title','Notifikasi')
@section('content')
<h1>Notifikasi ({{ $unread }} belum dibaca)</h1>
<form method="POST" action="{{ route('admin.notifications.readAll') }}">@csrf @method('PATCH')<button type="submit">Tandai semua dibaca</button></form>
@forelse($notifications as $notification)
<article style="padding:16px;margin:12px 0;border:1px solid #ddd;border-radius:12px;background:{{ $notification->is_read ? '#fff' : '#eef4ff' }}">
<strong>{{ $notification->title }}</strong><p>{{ $notification->message }}</p><small>{{ $notification->created_at }}</small>
<form method="POST" action="{{ route('admin.notifications.read',$notification->id) }}">@csrf @method('PATCH')
@if(!$notification->is_read)<button type="submit">Tandai dibaca</button>@endif
@if($notification->action_url)<button name="open" value="1">Buka detail</button>@endif
</form></article>
@empty<p>Belum ada notifikasi.</p>@endforelse
{{ $notifications->links() }}
@endsection