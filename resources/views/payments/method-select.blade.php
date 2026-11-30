<select name="method" data-payment-method data-receipt-methods="{{ implode(',', \App\Models\Payment::RECEIPT_METHODS) }}">
    @foreach(\App\Models\Payment::METHODS as $method => $label)
        @continue($method === 'card' && old('method') !== 'card')
        <option value="{{ $method }}" @selected(old('method', 'cash') === $method)>{{ __($label) }}</option>
    @endforeach
</select>
