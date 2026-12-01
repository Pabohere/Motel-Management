@extends('layouts.app')
@section('title', __('Reports'))
@section('content')
<h1>{{ __('Reports') }}</h1>
<div class="two-columns report-shortcuts">
    <a class="panel" href="{{ route('reports.daily') }}#guest-movements">ယနေ့ဧည့်သည်ဝင်/ထွက်စာရင်း</a>
    <a class="panel" href="{{ route('reports.daily') }}#receipts">ယနေ့ရရှိငွေ</a>
    @if(auth()->user()->isManager())
        <a class="panel" href="{{ route('reports.monthly') }}#monthly-receipts">လစဉ်ရရှိငွေ</a>
    @endif
    <a class="panel" href="{{ route('reports.daily') }}#room-usage">အခန်းအသုံးပြုမှုစာရင်း</a>
    <a class="panel" href="{{ route('reports.daily') }}#unpaid">မပေးရသေးသောငွေစာရင်း</a>
    <a class="panel" href="{{ route('stays.index', ['status' => 'completed']) }}">ယခင်တည်းခိုမှုမှတ်တမ်း</a>
</div>
@endsection
