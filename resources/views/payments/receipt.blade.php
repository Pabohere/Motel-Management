@extends('layouts.app')
@section('title', 'ငွေလက်ခံဖြတ်ပိုင်း')
@section('content')
<section class="panel narrow payment-receipt">
    <div class="page-heading">
        <div>
            <h1>ငွေလက်ခံဖြတ်ပိုင်း</h1>
            <p class="muted">ဖြတ်ပိုင်းအမှတ် {{ $payment->id }}</p>
        </div>
        <button type="button" class="btn report-actions" data-print>စာရွက်ထုတ်မည်</button>
    </div>
    <dl class="price-totals">
        <div><dt>ဧည့်သည်အမည်</dt><dd>{{ $stay->guest_name }}</dd></div>
        <div><dt>အခန်းနံပါတ်</dt><dd>{{ $stay->room->number }}</dd></div>
        <div><dt>ငွေလက်ခံသည့်ရက်</dt><dd>{{ $payment->created_at->locale('my')->isoFormat('OD MMMM OY · OH:Om') }}</dd></div>
        <div><dt>ငွေပေးချေသည့်နည်းလမ်း</dt><dd>{{ \App\Models\Payment::METHODS[$payment->method] ?? 'အခြား' }}</dd></div>
        @if($payment->reference)<div><dt>ငွေပေးချေမှုအမှတ်</dt><dd>{{ $payment->reference }}</dd></div>@endif
        <div><dt>ငွေလက်ခံသူ</dt><dd>{{ $payment->creator->name }}</dd></div>
        <div><dt>လက်ခံရရှိသည့်ငွေ</dt><dd>{{ \App\Services\MyanmarNumber::format($payment->amount) }} ကျပ်</dd></div>
        @if($payment->reversals_sum_amount)
            <div><dt>ပြန်အမ်းထားသည့်ငွေ</dt><dd>{{ \App\Services\MyanmarNumber::format(-$payment->reversals_sum_amount) }} ကျပ်</dd></div>
            <div><dt>အသားတင် လက်ခံရရှိသည့်ငွေ</dt><dd>{{ \App\Services\MyanmarNumber::format($payment->amount + $payment->reversals_sum_amount) }} ကျပ်</dd></div>
        @endif
    </dl>
    <a class="report-actions" href="{{ route('stays.show', $stay) }}">ဧည့်သည်မှတ်တမ်းသို့ ပြန်သွားမည်</a>
</section>
@endsection
