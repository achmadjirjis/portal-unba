@extends('errors.layout')
@section('code', '403')
@section('title', 'Akses ditolak')
@section('message', $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.')
@section('actions')
    @auth
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Kembali ke dasbor</a>
    @endauth
@endsection
