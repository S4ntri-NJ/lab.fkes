@extends('layouts.app')

@section('title','Notifikasi')

@section('content')

<h2 class="text-xl font-bold mb-4">Daftar Notifikasi</h2>

@foreach($notifikasis as $notif)

<div class="border-b py-3">
    {{ $notif->pesan }}
    <div class="text-sm text-gray-500">
        {{ $notif->created_at->diffForHumans() }}
    </div>
</div>

@endforeach

@endsection