@php
    $companionRows = old('companions', $companionRows ?? []);
@endphp
<section class="top-space" data-companions>
    @if($chooseGuestCount ?? false)
        <label>ဧည့်သည်ဦးရေ
            <select data-choose-guest-count data-reduce-confirm="ဖယ်မည့် ဧည့်သည်အချက်အလက်များ ပျက်သွားပါမည်။ ဆက်လုပ်မည်လား။">
                @for($count = 1; $count <= 50; $count++)
                    <option value="{{ $count }}" @selected($count === count($companionRows) + 1)>{{ \App\Services\MyanmarNumber::format($count) }} ဦး</option>
                @endfor
            </select>
        </label>
    @endif
    <h3>{{ __('အတူတည်းခိုသူများ') }}</h3>
    <p class="muted">{{ __('အပေါ်က အဓိကဆက်သွယ်သူအပြင် တည်းခိုမည့် လူကြီးနှင့်ကလေး တစ်ဦးချင်းစီကို ထည့်ပါ။') }}</p>
    <input type="hidden" name="companions_present" value="1">
    <div data-companion-rows>
        @foreach($companionRows as $index => $companion)
            @include('stays.companion-row', ['index' => $index, 'companion' => $companion])
        @endforeach
    </div>
    <template data-companion-template>@include('stays.companion-row', ['index' => '__INDEX__', 'companion' => []])</template>
    <button type="button" class="btn secondary" data-add-companion>{{ __('+ ဧည့်သည်ထပ်ထည့်ရန်') }}</button>
    <p aria-live="polite" data-guest-count></p>
    @foreach($errors->getMessages() as $field => $messages)
        @if(str_starts_with($field, 'companions'))<p class="field-error" role="alert">{{ $messages[0] }}</p>@endif
    @endforeach
    <noscript><p>{{ __('ဧည့်သည်ထပ်ထည့်ရန် ဤစာမျက်နှာကို စာမျက်နှာအသစ်တစ်ခုတွင် ပြန်ဖွင့်ကြည့်ပါ။') }}</p></noscript>
</section>
