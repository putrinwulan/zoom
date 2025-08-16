@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="card p-4">
    <h4 class="mb-3">Detail User</h4>
    <p><strong>ID User:</strong> {{ $user->id_user }}</p>
    <p><strong>Nama:</strong> {{ $user->nama_user }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>

    <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
