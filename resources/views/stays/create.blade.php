@extends('layouts.app')
@section('title', __('ဧည့်သည် Check-in'))
@section('content')
<div class="page-heading"><div><h1>{{ __('ဧည့်သည် Check-in') }}</h1></div><div class="record-actions"><a class="btn secondary" href="{{ route('reservations.create') }}">{{ __('အကြို Booking') }}</a><a href="{{ route('stays.index') }}">{{ __('← ဧည့်သည်စာရင်း') }}</a></div></div>
@if($rooms->isEmpty())
<div class="alert error">အားနေသောအခန်း မရှိသေးပါ။</div>
@else
<form class="panel check-in-form" data-confirm="ဧည့်သည်ကို လက်ခံပြီး အခန်းစာရင်းထဲ ထည့်မည်။ အတည်ပြုမည်လား။" method="post" action="{{ route('stays.store') }}" id="check-in-form" enctype="multipart/form-data">
    @csrf
<input type="hidden" name="request_key" value="{{ old('request_key', (string) Str::uuid()) }}">
    <h2>အခန်းအချက်အလက်</h2>
    <div class="form-grid">
        <label>{{ __('Room number') }}<select name="room_id" id="room-select" required autofocus><option value="">အခန်းရွေးချယ်ပါ</option>@foreach($rooms as $room)<option value="{{ $room->id }}" data-rate="{{ $room->rate }}" data-capacity="{{ $room->capacity }}" data-max-beds="{{ $room->max_extra_beds }}" data-bed-rate="{{ $room->extra_bed_rate }}" @selected(old('room_id', $selectedRoom?->id) == $room->id)>{{ $room->floor->number }} {{ __('ထပ်') }} · {{ $room->number }} · {{ __($room->roomType->name) }} · {{ \App\Services\MyanmarNumber::format($room->rate) }} {{ __('MMK / night') }}</option>@endforeach</select>@if($errors->has('room_id') || $errors->has('room_id.*'))<small class="field-error" role="alert">{{ $errors->first('room_id') ?: $errors->first('room_id.*') }}</small>@endif</label>
    </div>
    <h2 class="top-space">ဧည့်သည်အချက်အလက်</h2>
    <div class="form-grid">
        <label>{{ __('ဧည့်သည်အမည်') }}<input name="guest_name" value="{{ old('guest_name') }}" maxlength="150" required>@if($errors->has('guest_name') || $errors->has('guest_name.*'))<small class="field-error" role="alert">{{ $errors->first('guest_name') ?: $errors->first('guest_name.*') }}</small>@endif</label>
        <label>{{ __('ကျား / မ') }}<select name="gender" required><option value="">{{ __('ရွေးပါ') }}</option>@foreach(\App\Models\Stay::GENDERS as $value => $label)<option value="{{ $value }}" @selected(old('gender') === $value)>{{ __($label) }}</option>@endforeach</select>@if($errors->has('gender') || $errors->has('gender.*'))<small class="field-error" role="alert">{{ $errors->first('gender') ?: $errors->first('gender.*') }}</small>@endif</label>
        <label>{{ __('ဖုန်းနံပါတ်') }}<input name="phone" value="{{ old('phone') }}" type="tel" maxlength="40" required>@if($errors->has('phone') || $errors->has('phone.*'))<small class="field-error" role="alert">{{ $errors->first('phone') ?: $errors->first('phone.*') }}</small>@endif</label>
    </div>
    @include('stays.companions', ['chooseGuestCount' => true])
    @if(auth()->user()->canUploadDocuments())
        <section class="top-space" data-identity-picker data-file-limit="5">
            <h2>မှတ်ပုံတင် / အထောက်အထားဓာတ်ပုံ</h2>
            <p class="muted" id="identity-picker-help">ဓာတ်ပုံများကို တစ်ကြိမ်တည်း ရွေးနိုင်ပါသည်။ စုစုပေါင်း ၅ ဖိုင်အထိ ထည့်နိုင်ပါသည်။</p>
            <div class="identity-picker-actions">
                <label class="btn secondary">
                    ဓာတ်ပုံရိုက်မည်
                    <input class="sr-only" name="identity_documents[]" type="file" accept="image/*" capture="environment" aria-describedby="identity-picker-help">
                </label>
                <label class="btn secondary">
                    ဖုန်းထဲမှ ဓာတ်ပုံရွေးမည်
                    <input class="sr-only" name="identity_documents[]" type="file" multiple accept="image/jpeg,image/png,image/webp,application/pdf" aria-describedby="identity-picker-help">
                </label>
                <output class="muted" data-identity-count aria-live="polite"></output>
            </div>
            @if($errors->has('identity_documents') || $errors->has('identity_documents.*'))
                <p class="field-error" role="alert">{{ $errors->first('identity_documents') ?: $errors->first('identity_documents.*') }}</p>
            @endif
        </section>
    @endif
    <h2 class="top-space">တည်းခိုမည့်အချက်အလက်</h2>
    <div class="form-grid">
        <label>{{ __('ဝင်ချိန်') }}<input name="check_in_at" id="check-in" type="datetime-local" value="{{ old('check_in_at', now()->format('Y-m-d\TH:i')) }}" required>@if($errors->has('check_in_at') || $errors->has('check_in_at.*'))<small class="field-error" role="alert">{{ $errors->first('check_in_at') ?: $errors->first('check_in_at.*') }}</small>@endif</label>
        <label>{{ __('ထွက်ရန် သတ်မှတ်ချိန်') }}<input name="expected_check_out_at" id="check-out" type="datetime-local" min="{{ now()->addMinute()->format('Y-m-d\TH:i') }}" value="{{ old('expected_check_out_at', now()->addDay()->setTime(12, 0)->format('Y-m-d\TH:i')) }}" required>@if($errors->has('expected_check_out_at') || $errors->has('expected_check_out_at.*'))<small class="field-error" role="alert">{{ $errors->first('expected_check_out_at') ?: $errors->first('expected_check_out_at.*') }}</small>@endif</label>
    </div>
    @include('stays.extra-bed-fields', ['compactExtraBeds' => true])
    <h2 class="top-space">{{ __('ငွေစာရင်း') }}</h2>
    <p class="muted">{{ __('အခန်းခမှာ တည်းခိုမှုတစ်ခုလုံးအတွက် ဖြစ်ပါသည်။ နှုန်း × ညအရေအတွက် တွက်ပေးမည်။ မသိမ်းမီ စစ်ဆေး/ပြင်ဆင်နိုင်ပါသည်။') }}</p>
    <div class="form-grid">
        <label>{{ __('အခန်းခ စုစုပေါင်း (MMK)') }}<input name="room_charge" id="room-charge" data-manual="{{ old('room_charge') !== null ? 'true' : 'false' }}" type="number" value="{{ old('room_charge', $selectedRoom?->rate ?? 0) }}" min="0" max="100000000" required><button class="text-link" type="button" id="calculate-rate">{{ __('Use nightly rate') }}</button>@if($errors->has('room_charge') || $errors->has('room_charge.*'))<small class="field-error" role="alert">{{ $errors->first('room_charge') ?: $errors->first('room_charge.*') }}</small>@endif</label>
        <label>{{ __('ငွေပေးချေမှု') }}<select name="payment_term" required><option value="">{{ __('ရွေးပါ') }}</option><option value="immediate" @selected(old('payment_term', 'immediate') === 'immediate')>{{ __('လက်ငင်း') }}</option><option value="credit" @selected(old('payment_term') === 'credit')>{{ __('အကြွေး') }}</option></select><small class="muted">{{ __('လက်ငင်းဆို အခန်းခနှင့် Extra bed ခ အပြည့်ပေးရမည်။ အကြွေးဖြစ်ပါက ကျန်ငွေရှိလည်း Check-out လုပ်နိုင်သည်။') }}</small>@if($errors->has('payment_term') || $errors->has('payment_term.*'))<small class="field-error" role="alert">{{ $errors->first('payment_term') ?: $errors->first('payment_term.*') }}</small>@endif</label>
        <label>{{ __('ယခု ပေးငွေ (MMK)') }}<input name="deposit" data-manual="{{ old('deposit') !== null ? 'true' : 'false' }}" type="number" value="{{ old('deposit', 0) }}" min="0" max="100000000" required>@if($errors->has('deposit') || $errors->has('deposit.*'))<small class="field-error" role="alert">{{ $errors->first('deposit') ?: $errors->first('deposit.*') }}</small>@endif</label>
        <label>{{ __('ငွေပေးနည်း') }}@include('payments.method-select')@if($errors->has('method') || $errors->has('method.*'))<small class="field-error" role="alert">{{ $errors->first('method') ?: $errors->first('method.*') }}</small>@endif</label>
        <label class="receipt-field" data-receipt-field>{{ __('ငွေပေးချေမှု အထောက်အထားပုံ') }}<input name="payment_receipt" type="file" accept="image/jpeg,image/png,image/webp"><small class="muted">{{ __('ဓာတ်ပုံ 5 MB အထိ · ဝန်ထမ်းသာ ကြည့်နိုင်သည်') }}</small></label>
    </div>
    <h2 class="top-space">{{ __('Review and confirm') }}</h2>
<dl class="price-totals"><div><dt>{{ __('Guest') }}</dt><dd data-review-guest>—</dd></div><div><dt>{{ __('Room') }}</dt><dd data-review-room>—</dd></div><div><dt>{{ __('Stay dates') }}</dt><dd data-review-dates>—</dd></div></dl>
@include('stays.price-summary', ['showPayment' => true])
    <label>{{ __('မှတ်ချက်') }}<textarea name="notes" maxlength="2000" rows="3">{{ old('notes') }}</textarea>@if($errors->has('notes') || $errors->has('notes.*'))<small class="field-error" role="alert">{{ $errors->first('notes') ?: $errors->first('notes.*') }}</small>@endif</label>
    <div class="form-footer"><a class="btn secondary" href="{{ route('stays.index') }}">{{ __('Cancel') }}</a><button class="btn">{{ __('Check-in လုပ်မည် →') }}</button></div>
</form>
@endif
@endsection
