<div class="rounded-xl border border-border bg-surface-card p-5">
    <h3 class="text-base font-medium text-content">Trading Payment</h3>

    @if (session('success'))
        <div class="mt-3 rounded-lg bg-success-light px-3 py-2 text-sm text-success">{{ session('success') }}</div>
    @endif
    @if (session('message'))
        <div class="mt-3 rounded-lg bg-danger-light px-3 py-2 text-sm text-danger">{{ session('message') }}</div>
    @endif

    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium text-content-secondary">Amount</label>
            <input type="number" step="0.01" min="0" wire:model.defer="amount"
                   class="w-full rounded-lg border border-border bg-surface-alt px-3 py-2.5 text-sm text-content focus:outline-none focus:ring-1 focus:ring-primary">
            @error('amount') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-content-secondary">Payment Method</label>
            <div class="rounded-lg border border-border bg-surface-alt px-3 py-2.5 text-sm text-content">{{ $method ?? 'Not configured' }}</div>
        </div>
        @if(!empty($walletAddress))
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-content-secondary">Wallet Address</label>
                <div class="break-all rounded-lg border border-border bg-surface-alt px-3 py-2.5 font-mono text-xs text-content">{{ $walletAddress }}</div>
            </div>
        @endif
    </div>

    <button type="button" wire:click="completePayment" wire:loading.attr="disabled"
            class="mt-5 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary-hover disabled:opacity-60">
        <span wire:loading.remove>Submit Payment</span>
        <span wire:loading>Submitting...</span>
    </button>
</div>
