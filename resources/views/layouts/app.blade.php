<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#8b70db"><meta name="description" content="TEMPO membantu membangun kebiasaan tepat waktu melalui edukasi regulasi diri, perencanaan, dan refleksi.">
    <title>@yield('title', 'Beranda') · TEMPO</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/tempo.css') }}">
    <script src="{{ asset('js/tempo.js') }}" defer></script>
</head>
<body class="{{ auth()->check() ? 'app-body' : 'public-body' }}" @auth data-user="{{ auth()->id() }}" data-reminder="{{ auth()->user()->role === 'employee' && auth()->user()->reminder_enabled ? \App\Support\Tempo::reminderTime(auth()->user()) : '' }}" data-timezone="{{ config('app.timezone') }}" @endauth>
<a href="#main" class="skip-link">Lewati ke konten</a>
@auth
@php
$supervisor = auth()->user()->role === 'supervisor';
$navigation = $supervisor ? [['supervisor','home','Dashboard','supervisor*']] : [['home','home','Beranda','beranda'],['education','book','Edukasi Regulasi Diri','edukasi*'],['target','target','Atur Target','target'],['reminder','bell','Pengingat & Checklist','pengingat'],['progress','chart','Progres Kehadiran','progres'],['reflection','edit','Evaluasi Diri','evaluasi'],['plan','sparkles','Rencana Perbaikan','rencana']];
@endphp
<aside class="sidebar" id="sidebar">
    <x-brand />
    <p class="nav-caption">{{ $supervisor ? 'RUANG SUPERVISOR' : 'RUANG KARYAWAN' }}</p>
    <nav aria-label="Menu utama">@foreach($navigation as [$route,$icon,$label,$pattern])<a href="{{ route($route) }}" class="nav-link {{ request()->is($pattern) ? 'active' : '' }}" @if(request()->is($pattern)) aria-current="page" @endif><x-icon :name="$icon" /><span>{{ $label }}</span>@if($route === 'education')<span class="nav-dot"></span>@endif</a>@endforeach</nav>
    <div class="sidebar-bottom"><div class="sidebar-note"><x-icon name="heart" /><strong>Pelan-pelan, jadi kebiasaan.</strong><p>Setiap langkah kecilmu berarti.</p></div>
    @unless($supervisor)<a href="/profil" class="nav-link {{ request()->is('profil') ? 'active' : '' }}"><x-icon name="user" />Profil Saya</a>@endunless
    <form action="/logout" method="post">@csrf<button class="nav-link logout" type="submit"><x-icon name="logout" />Keluar</button></form></div>
</aside>
<div class="app-shell">
    <header class="topbar"><div class="breadcrumb"><button class="icon-button mobile-menu" aria-label="Buka menu" aria-expanded="false" data-menu><x-icon name="menu" /></button><span>TEMPO</span><span class="slash">/</span><strong>@yield('title', 'Beranda')</strong></div><div class="topbar-right"><span class="demo-pill">Demo magang</span><span class="header-date">{{ today()->locale('id')->translatedFormat('d F Y') }}</span>@unless($supervisor)<a href="/pengingat" class="icon-button notification-link" aria-label="Pengingat"><x-icon name="bell" />@if(auth()->user()->reminder_enabled)<i></i>@endif</a>@endunless<a class="avatar" href="{{ $supervisor ? '/supervisor' : '/profil' }}" aria-label="Profil {{ auth()->user()->name }}">{{ mb_substr(auth()->user()->name,0,1) }}</a></div></header>
    <main id="main" class="main-content">
        @if(session('success'))<div class="alert success" role="status"><x-icon name="check" /><span>{{ session('success') }}</span></div>@endif
        @if($errors->any())<div class="alert error" role="alert"><x-icon name="info" /><div><strong>Periksa kembali isianmu.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>@endif
        @yield('content')
        <footer class="app-footer"><span>© {{ date('Y') }} TEMPO</span><span>Tepat, Evaluatif, Mandiri, Produktif, Optimal.</span><span>Data kehadiran contoh</span></footer>
    </main>
</div>
@unless($supervisor)<nav class="bottom-nav" aria-label="Navigasi ponsel">@foreach([['home','home','Beranda'],['education','book','Edukasi'],['reminder','bell','Pengingat'],['progress','chart','Progres'],['profile','user','Profil']] as [$route,$icon,$label])<a href="{{ route($route) }}" class="{{ request()->routeIs($route) || ($route === 'education' && request()->routeIs('lesson')) ? 'active' : '' }}"><x-icon :name="$icon" /><span>{{ $label }}</span></a>@endforeach</nav>@endunless
@else
    @yield('content')
@endauth
<div class="reminder-toast" id="reminder-toast" role="status" hidden><span class="icon-tile"><x-icon name="bell" /></span><div><strong>Waktunya bersiap!</strong><p>Siapkan perlengkapan dan cek perjalananmu. Kamu pasti bisa.</p><a href="/pengingat">Buka checklist</a></div><button class="icon-button" data-dismiss-toast aria-label="Tutup pengingat">×</button></div>
</body>
</html>
