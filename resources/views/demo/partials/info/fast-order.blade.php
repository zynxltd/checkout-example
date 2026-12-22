<form class="cp-fast" method="post" action="{{ route('demo.fast-order') }}">
    @csrf
    @if (session('fast_order') || $errors->any())
        <p class="cp-fast__note" role="alert">{{ session('fast_order') ?: $errors->first() }}</p>
    @endif
    <div class="cp-fast__row cp-fast__row--head" aria-hidden="true"><span>Product code</span><span>How many</span></div>
    @for ($i = 0; $i < 5; $i++)
        <div class="cp-fast__row">
            <input type="text" name="codes[]" value="{{ old('codes.'.$i) }}" maxlength="20" autocomplete="off" aria-label="Product code {{ $i + 1 }}" placeholder="{{ $i === 0 ? 'For example 511603' : '' }}">
            <input type="number" name="qty[]" value="{{ old('qty.'.$i, 1) }}" min="1" max="99" aria-label="How many of product {{ $i + 1 }}">
        </div>
    @endfor
    <button class="cp-btn" type="submit">Add to basket</button>
</form>
