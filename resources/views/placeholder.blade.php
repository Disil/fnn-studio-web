@extends('layouts.app')

@section('title', $pageTitle ?? 'Halaman')
@section('breadcrumb', $breadcrumb ?? 'Modul')

@section('content')
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-lg font-semibold text-slate-900">{{ $pageTitle ?? 'Modul' }}</h2>
        <p class="mt-1 text-sm text-slate-600">{{ $description ?? 'Modul ini akan diimplementasikan pada Phase berikutnya.' }}</p>
    </div>
@endsection
