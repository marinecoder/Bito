@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />
    <x-error-alert />

    {{-- Ticker Tape --}}
    @include('user.partials.ticker-tape')

    {{-- Quick Nav --}}
    @include('user.partials.quick-nav')

    {{-- Page Header --}}
    @include('user.partials.page-header', ['title' => 'Withdrawal Account Details', 'subtitle' => 'Manage the bank and wallet addresses used for your withdrawals'])

    <div class="rounded-xl bg-surface-raised border border-surface-border overflow-hidden">
        <div class="px-5 py-4 border-b border-surface-border flex items-center gap-2">
            <x-icon name="wallet" class="w-5 h-5 text-primary" />
            <h3 class="text-sm font-semibold text-content-primary">Payout Information</h3>
        </div>
        <form id="updatewithdrawalinfo" method="POST" action="{{ route('updateacount') }}" class="p-5 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="bank_name" class="block text-sm font-medium text-content-secondary mb-1">Bank Name</label>
                    <input type="text" name="bank_name" id="bank_name" value="{{ Auth::user()->bank_name }}"
                           class="w-full px-3 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-content-primary text-sm focus:outline-none focus:ring-1 focus:ring-primary"
                           placeholder="Enter bank name">
                </div>
                <div>
                    <label for="account_name" class="block text-sm font-medium text-content-secondary mb-1">Account Name</label>
                    <input type="text" name="account_name" id="account_name" value="{{ Auth::user()->account_name }}"
                           class="w-full px-3 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-content-primary text-sm focus:outline-none focus:ring-1 focus:ring-primary"
                           placeholder="Enter account name">
                </div>
                <div>
                    <label for="account_no" class="block text-sm font-medium text-content-secondary mb-1">Account Number</label>
                    <input type="text" name="account_no" id="account_no" value="{{ Auth::user()->account_number }}"
                           class="w-full px-3 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-content-primary text-sm focus:outline-none focus:ring-1 focus:ring-primary"
                           placeholder="Enter account number">
                </div>
                <div>
                    <label for="swiftcode" class="block text-sm font-medium text-content-secondary mb-1">Swift Code</label>
                    <input type="text" name="swiftcode" id="swiftcode" value="{{ Auth::user()->swift_code }}"
                           class="w-full px-3 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-content-primary text-sm focus:outline-none focus:ring-1 focus:ring-primary"
                           placeholder="Enter swift code">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="btc_address" class="block text-sm font-medium text-content-secondary mb-1">Bitcoin Address</label>
                    <input type="text" name="btc_address" id="btc_address" value="{{ Auth::user()->btc_address }}"
                           class="w-full px-3 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-content-primary text-sm focus:outline-none focus:ring-1 focus:ring-primary"
                           placeholder="Enter Bitcoin address">
                    <p class="text-xs text-content-tertiary mt-1">Used to withdraw your funds in BTC.</p>
                </div>
                <div>
                    <label for="eth_address" class="block text-sm font-medium text-content-secondary mb-1">Ethereum Address</label>
                    <input type="text" name="eth_address" id="eth_address" value="{{ Auth::user()->eth_address }}"
                           class="w-full px-3 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-content-primary text-sm focus:outline-none focus:ring-1 focus:ring-primary"
                           placeholder="Enter Ethereum address">
                </div>
                <div>
                    <label for="ltc_address" class="block text-sm font-medium text-content-secondary mb-1">Litecoin Address</label>
                    <input type="text" name="ltc_address" id="ltc_address" value="{{ Auth::user()->ltc_address }}"
                           class="w-full px-3 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-content-primary text-sm focus:outline-none focus:ring-1 focus:ring-primary"
                           placeholder="Enter Litecoin address">
                </div>
                <div>
                    <label for="usdt_address" class="block text-sm font-medium text-content-secondary mb-1">USDT (TRC20) Address</label>
                    <input type="text" name="usdt_address" id="usdt_address" value="{{ Auth::user()->usdt_address }}"
                           class="w-full px-3 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-content-primary text-sm focus:outline-none focus:ring-1 focus:ring-primary"
                           placeholder="Enter USDT TRC20 address">
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-primary hover:bg-primary-dark text-content-inverse text-sm font-semibold transition-colors">
                    Save Changes
                </button>
                <span id="withdrawal-save-status" class="text-xs text-content-tertiary"></span>
            </div>
        </form>
    </div>

@endsection

@section('scripts')
@parent
<script>
    (function () {
        var form = document.getElementById('updatewithdrawalinfo');
        if (!form) return;
        var status = document.getElementById('withdrawal-save-status');

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            status.textContent = 'Saving...';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            }).then(function (response) {
                return response.json();
            }).then(function (data) {
                if (data && data.status === 200) {
                    status.textContent = data.success || 'Withdrawal information updated successfully.';
                    status.className = 'text-xs text-gain';
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Saved',
                            text: data.success || 'Withdrawal information updated successfully.',
                            background: '#161A1E',
                            color: '#E8EAED'
                        });
                    }
                } else {
                    status.textContent = 'Unable to save changes. Please try again.';
                    status.className = 'text-xs text-loss';
                }
            }).catch(function () {
                status.textContent = 'Unable to save changes. Please try again.';
                status.className = 'text-xs text-loss';
            });
        });
    })();
</script>
@endsection
