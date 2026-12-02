@extends('layouts.app')

@section('title', $pageTitle ?? 'Halaman')
@section('breadcrumb', $breadcrumb ?? 'Modul')

@section('content')
    <div class="rounded-xl border border-ink/10 bg-white p-6 shadow-xs">
        <h2 class="text-lg font-semibold text-ink">{{ $pageTitle ?? 'Modul' }}</h2>
        <p class="mt-1 text-sm text-ink-muted">{{ $description ?? 'Modul ini akan diimplementasikan pada Phase berikutnya.' }}</p>
    </div>
@endsection
