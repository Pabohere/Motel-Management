<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <script>try { document.documentElement.dataset.theme = localStorage.getItem('motel-theme') === 'dark' ? 'dark' : 'light'; } catch (_) { document.documentElement.dataset.theme = 'light'; }</script>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="preload" href="{{ asset('fonts/noto-sans-myanmar-variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    <title>@yield('title') · မိုတယ်</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
    <link rel="stylesheet" href="{{ asset('glass.css') }}?v={{ filemtime(public_path('glass.css')) }}">
    <link rel="stylesheet" href="{{ asset('reference.css') }}?v={{ filemtime(public_path('reference.css')) }}">
    @include('pwa-head')
</head>
<body>
@php
    $navigation = [
        'dashboard' => ['label' => 'အနှစ်ချုပ်', 'icon' => 'grid', 'active' => request()->routeIs('dashboard')],
        'rooms.index' => ['label' => 'အခန်းများ', 'icon' => 'home', 'active' => request()->routeIs('rooms.*')],
        'stays.index' => ['label' => 'ဧည့်သည်စာရင်း', 'icon' => 'users', 'active' => request()->routeIs('stays.*')],
        'reservations.index' => ['label' => 'Booking စာရင်း', 'icon' => 'calendar', 'active' => request()->routeIs('reservations.*')],
        'payments.index' => ['label' => 'Payments', 'icon' => 'wallet', 'active' => request()->routeIs('payments.*')],
        'reports.index' => ['label' => 'Reports', 'icon' => 'calendar', 'active' => request()->routeIs('reports.*')],
        'settings' => ['label' => 'Settings', 'icon' => 'key', 'active' => request()->routeIs('settings', 'users.*', 'audit.*')],
    ];
    $primaryRoutes = ['dashboard', 'rooms.index', 'stays.index', 'payments.index', 'reports.index'];
    $moreActive = request()->routeIs('password.*') || collect($navigation)->except($primaryRoutes)->contains('active', true);
@endphp
<div class="shell">
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="brand profile-brand"><span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><span>{{ auth()->user()->name }}<small>{{ auth()->user()->isManager() ? __('မန်နေဂျာ') : __('ဝန်ထမ်း') }}</small></span></a>
        <p class="nav-label">{{ __('လုပ်ငန်းဆောင်ရွက်မှု') }}</p>
        <nav aria-label="{{ __('အဓိကမီနူး') }}">
            @foreach($navigation as $route => $item)
                @continue(!in_array($route, $primaryRoutes, true))
                <a class="{{ $item['active'] ? 'active' : '' }}" href="{{ route($route) }}" @if($item['active']) aria-current="page" @endif>@include('icon', ['name' => $item['icon']]){{ __($item['label']) }}</a>
            @endforeach
        </nav>
        <nav aria-label="{{ __('အခြားမီနူးများ') }}">
            @foreach(collect($navigation)->except($primaryRoutes) as $route => $item)
                <a class="{{ $item['active'] ? 'active' : '' }}" href="{{ route($route) }}" @if($item['active']) aria-current="page" @endif>@include('icon', ['name' => $item['icon']]){{ __($item['label']) }}</a>
            @endforeach
        </nav>
        <div class="sidebar-bottom">@include('pwa-install-button')<span class="avatar">{{ mb_substr(auth()->user()->name,0,1) }}</span><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->isManager() ? __('မန်နေဂျာ') : __('ဝန်ထမ်း') }}</small><a href="{{ route('password.edit') }}">{{ __('စကားဝှက်ပြောင်းရန်') }}</a><form method="post" action="{{ route('logout') }}">@csrf<button class="logout">{{ __('စနစ်မှထွက်ရန်') }}</button></form></div>
    </aside>
    <main>
        <header class="topbar"><strong class="topbar-title">@yield('title')</strong><div class="topbar-tools">
            <button class="mobile-extra-menu btn secondary {{ $moreActive ? 'active' : '' }}" type="button" data-mobile-menu-open aria-controls="mobile-menu" aria-haspopup="dialog" aria-expanded="false">@include('icon', ['name' => 'menu'])<span>{{ __('ပိုမို') }}</span></button>
            <button type="button" class="theme-toggle" data-theme-toggle data-label-dark="{{ __('Dark mode') }}" data-label-light="{{ __('Light mode') }}" aria-label="{{ __('အမှောင် / အလင်း ပြောင်းရန်') }}" aria-pressed="false">☾ <span>{{ __('Dark mode') }}</span></button>
            <span class="date">{{ now()->locale(app()->getLocale())->isoFormat('OD MMMM OY · OH:Om') }}</span>
        </div></header>
        <div class="content">@if(session('success'))<div class="alert success" role="status">✓ {{ session('success') }}</div>@endif @if($errors->any())<div class="alert error" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif @yield('content')<footer>{{ __('ဝန်ထမ်းသုံးစနစ် · မြန်မာကျပ် · မြန်မာစံတော်ချိန်') }}</footer></div>
    </main>
</div>
<nav class="mobile-bottom-nav" aria-label="{{ __('အဓိကမီနူး') }}">
    @foreach($primaryRoutes as $route)
        @php($item = $navigation[$route])
        <a href="{{ route($route) }}" class="mobile-nav-item {{ $item['active'] ? 'active' : '' }}" @if($item['active']) aria-current="page" @endif>@include('icon', ['name' => $item['icon']])<span>{{ __($item['label']) }}</span></a>
    @endforeach
</nav>
<dialog class="mobile-menu-dialog" id="mobile-menu" aria-labelledby="mobile-menu-title">
    <div class="mobile-menu-heading"><h2 id="mobile-menu-title">{{ __('ပိုမို') }}</h2><button type="button" class="mobile-menu-close" data-mobile-menu-close aria-label="{{ __('ပိတ်ရန်') }}" autofocus>@include('icon', ['name' => 'close'])</button></div>
    <div class="mobile-menu-profile"><span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><div><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->isManager() ? __('မန်နေဂျာ') : __('ဝန်ထမ်း') }}</small></div></div>
    <nav class="mobile-menu-links" aria-label="{{ __('အခြားမီနူးများ') }}">
        @foreach($navigation as $route => $item)
            @continue(in_array($route, $primaryRoutes, true))
            <a href="{{ route($route) }}" class="{{ $item['active'] ? 'active' : '' }}" @if($item['active']) aria-current="page" @endif>@include('icon', ['name' => $item['icon']])<span>{{ __($item['label']) }}</span>@if($item['active'])<span class="mobile-current-marker" aria-hidden="true">@include('icon', ['name' => 'check'])</span>@endif</a>
        @endforeach
        <a href="{{ route('password.edit') }}" class="{{ request()->routeIs('password.*') ? 'active' : '' }}" @if(request()->routeIs('password.*')) aria-current="page" @endif>@include('icon', ['name' => 'key'])<span>{{ __('စကားဝှက်ပြောင်းရန်') }}</span></a>
    </nav>
    @include('pwa-install-button')
    <form method="post" action="{{ route('logout') }}" class="mobile-menu-logout">@csrf<button type="submit">@include('icon', ['name' => 'logout']){{ __('စနစ်မှထွက်ရန်') }}</button></form>
</dialog>
<dialog class="operation-confirmation panel" id="operation-confirmation" aria-labelledby="operation-confirmation-title" aria-describedby="operation-confirmation-message">
    <h2 id="operation-confirmation-title">လုပ်ဆောင်ချက် အတည်ပြုရန်</h2>
    <p id="operation-confirmation-message"></p>
    <div class="record-actions">
        <button class="btn secondary" type="button" data-confirmation-cancel autofocus>မလုပ်တော့ပါ</button>
        <button class="btn" type="button" data-confirmation-accept>အတည်ပြုမည်</button>
    </div>
</dialog>
@include('pwa-controls')
<script src="{{ asset('app.js') }}?v={{ filemtime(public_path('app.js')) }}" defer></script></body></html>
