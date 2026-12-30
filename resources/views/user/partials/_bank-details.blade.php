{{-- Bank Transfer Details Partial --}}
@php $pm = $payment_mode; @endphp

<div class="space-y-[10px]">
    @foreach([
        ['bankname',       'Bank Name',       false],
        ['account_name',   'Account Name',    false],
        ['account_number', 'Account Number',  true],
        ['swift_code',     'Swift / BIC Code', true],
    ] as [$field, $label, $mono])
    @if(!empty($pm->$field))
    <div x-data="{ copied: false }">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">{{ $label }}</div>
        <div class="addr-field">
            <input type="text" x-ref="f{{ $loop->index }}" value="{{ $pm->$field }}" readonly
                   class="flex-1 bg-transparent border-none outline-none text-[.8rem] text-[#888] select-all min-w-0 {{ $mono ? 'font-sora' : '' }}">
            <button @click="navigator.clipboard.writeText($refs.f{{ $loop->index }}.value); copied = true; setTimeout(() => copied = false, 2000)"
                    class="copy-btn flex-shrink-0">
                <i class="fa-regular fa-copy"></i>
                <span x-text="copied ? 'Copied!' : 'Copy'"></span>
            </button>
        </div>
    </div>
    @endif
    @endforeach
</div>
