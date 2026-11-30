@extends('layouts.app')
@section('content')
<div class="admin-shell">
    <aside class="admin-side"><a class="admin-brand" href="{{ route('admin.dashboard') }}">MV <span>ADMIN</span></a>
        <a href="{{ route('admin.dashboard') }}">▦ Dashboard</a>
        <a href="{{ route('admin.destinations.index') }}">⌖ Destinasi</a>
        <a href="{{ route('admin.packages.index') }}">✧ Paket Trip</a>
        <a href="{{ route('admin.vehicles.index') }}">▣ Kendaraan</a>
        <a href="{{ route('admin.bookings.index') }}">▤ Pesanan</a>
        <a href="{{ route('admin.reports.index') }}">▧ Laporan</a>
    </aside>
    <section class="admin-content">
        <div class="admin-top"><div><span class="eyebrow">MANAGEMENT CONSOLE</span><h1>@yield('admin_title','Dashboard')</h1></div><span class="admin-user">{{ auth()->user()->name }}</span></div>
        @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert danger">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="alert danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('admin_content')
    </section>
</div>
@endsection
