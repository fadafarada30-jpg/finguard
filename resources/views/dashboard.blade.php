@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    @if (auth()->user()->hasRole('hq_admin'))
        @include('dashboard-hq')
    @elseif (auth()->user()->hasRole('branch_admin'))
        @include('dashboard-branch')
    @elseif (auth()->user()->hasRole('staff'))
        @include('dashboard-staff')
    @elseif (auth()->user()->hasRole('auditor'))
        @include('dashboard-auditor')
    @else
        <div class="card">
            <h1>Dashboard</h1>
            <p class="muted">Peran Anda belum memiliki tampilan dashboard.</p>
        </div>
    @endif
@endsection
