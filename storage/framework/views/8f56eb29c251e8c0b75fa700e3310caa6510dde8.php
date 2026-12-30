
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

<div class="inner-page">

  
  <div class="inner-hdr">
    <div class="inner-back" onclick="window.location.href='<?php echo e(url('dashboard/deposits')); ?>'"><i class="fa-solid fa-chevron-left"></i></div>
    <div class="inner-title"><?php echo e(session('loan_repayment') ? 'Loan Repayment' : 'Make Payment'); ?></div>
  </div>

  
  <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.danger-alert','data' => []]); ?>
<?php $component->withName('danger-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
  <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.success-alert','data' => []]); ?>
<?php $component->withName('success-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
  <?php if (isset($component)) { $__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975 = $component; } ?>
<?php $component = $__env->getContainer()->make(App\View\Components\Alert::class, []); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975)): ?>
<?php $component = $__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975; ?>
<?php unset($__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975); ?>
<?php endif; ?>

  
  <?php echo $__env->make('user.partials.ticker-tape', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  
  <?php if(session('loan_repayment')): ?>
  <div class="flex items-start gap-[9px] bg-[rgba(74,108,247,.05)] border border-[rgba(74,108,247,.15)] rounded-[13px] p-[14px] mb-[14px]">
    <i class="fa-solid fa-circle-info text-blue2 text-[.85rem] flex-shrink-0 mt-0.5"></i>
    <div>
      <div class="text-[.84rem] font-semibold text-blue2 mb-1">Loan Repayment — Installment #<?php echo e(session('loan_installment_number')); ?></div>
      <div class="text-[.76rem] text-[#555] leading-[1.55]">
        This deposit will be applied to your loan repayment once verified by admin.
        After completing payment, upload your proof below.
      </div>
    </div>
  </div>
  <?php endif; ?>

  
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-[14px]">
        <div class="w-[48px] h-[48px] rounded-[12px] bg-[rgba(74,108,247,.08)] flex items-center justify-center flex-shrink-0 overflow-hidden">
          <?php if(!empty($payment_mode->img_url)): ?>
            <img src="<?php echo e($payment_mode->img_url); ?>" alt="<?php echo e($payment_mode->name); ?>" class="w-[32px] h-[32px] object-contain">
          <?php else: ?>
            <i class="fa-solid fa-wallet text-blue2 text-[1.1rem]"></i>
          <?php endif; ?>
        </div>
        <div>
          <div class="font-medium text-[.95rem]"><?php echo e($payment_mode->name); ?></div>
          <div class="text-[#444] text-[.72rem] mt-0.5">Payment method</div>
        </div>
      </div>
      <div class="text-right">
        <div class="font-sora font-bold text-[1.5rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($amount); ?></div>
        <div class="text-[#444] text-[.68rem] mt-0.5">Amount due</div>
      </div>
    </div>
  </div>

  
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">

    <?php if($title == 'Complete Payment'): ?>
    
    <div class="text-center py-2">
      <div class="inline-flex items-center gap-2 px-[12px] py-[5px] rounded-[20px] bg-[rgba(74,108,247,.1)] border border-[rgba(74,108,247,.2)] text-blue2 text-[.74rem] font-medium mb-[18px]">
        <span class="w-[6px] h-[6px] rounded-full bg-blue2 animate-pulse inline-block"></span>
        Awaiting Payment
      </div>
      <p class="text-[.84rem] text-white font-medium mb-[16px]">
        Send <span class="text-blue2 font-bold"><?php echo \App\Helpers\CurrencyHelper::formatForUser($amount); ?></span> to the address below or scan the <?php echo e($coin); ?> QR code.
      </p>
      <div x-data="{ copied: false }" class="mb-[18px]">
        <div class="addr-field">
          <span class="addr-txt select-all"><?php echo e($p_address); ?></span>
          <button @click="navigator.clipboard.writeText('<?php echo e($p_address); ?>'); copied = true; setTimeout(() => copied = false, 2000)"
                  class="copy-btn">
            <i class="fa-regular fa-copy"></i>
            <span x-text="copied ? 'Copied!' : 'Copy'"></span>
          </button>
        </div>
      </div>
      <div class="inline-block p-2 bg-white rounded-[14px] mb-[16px]">
        <img width="180" height="180" alt="Payment QR code" src="<?php echo e($p_qrcode); ?>" class="rounded-[10px] block">
      </div>
      <div class="flex items-start gap-[9px] bg-[rgba(245,197,66,.04)] border border-[rgba(245,197,66,.12)] rounded-[9px] p-[10px] text-left">
        <i class="fa-solid fa-triangle-exclamation text-ylw text-[.8rem] flex-shrink-0 mt-0.5"></i>
        <span class="text-[.74rem] text-[#777] leading-[1.55]">You can exit this page after completing payment. The system will track your payment and update your account automatically.</span>
      </div>
    </div>

    <?php else: ?>
    
    <?php
      if ($payment_mode->name == 'Bitcoin')       { $coin = 'BTC'; }
      elseif ($payment_mode->name == 'Litecoin')  { $coin = 'LTC'; }
      elseif ($payment_mode->name == 'Ethereum')  { $coin = 'ETH'; }
      elseif ($payment_mode->name == 'BUSD')      { $coin = 'BUSD'; }
      else                                         { $coin = 'USDT.TRC20'; }
    ?>

    
    <div class="flex items-start gap-[9px] bg-[rgba(74,108,247,.05)] border border-[rgba(74,108,247,.15)] rounded-[9px] p-[12px] mb-[16px]">
      <i class="fa-solid fa-circle-info text-blue2 text-[.8rem] flex-shrink-0 mt-0.5"></i>
      <p class="text-[.78rem] text-[#aaa] leading-[1.55]">
        You are to make payment of <strong class="text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($amount); ?></strong> using your selected payment method.
      </p>
    </div>

    
    <?php if(!empty($payment_mode->barcode)): ?>
    <div class="flex justify-center mb-[16px]">
      <div class="p-2 bg-white rounded-[14px] inline-block">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=<?php echo e($payment_mode->wallet_address); ?>" alt="QR Code" class="max-w-[180px] rounded-[8px] block">
      </div>
    </div>
    <?php endif; ?>

    
    <?php if($settings->deposit_option != 'manual' && !session('loan_repayment')): ?>
      <?php if(in_array($payment_mode->name, ['Bitcoin', 'Litecoin', 'Ethereum', 'USDT', 'BUSD'])): ?>
        <?php if($payment_mode->name == 'USDT' && $settings->auto_merchant_option == 'Binance' && $settings->deposit_option == 'auto'): ?>
          <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('user.crypto-payment', [])->html();
} elseif ($_instance->childHasBeenRendered('pLDtJr1')) {
    $componentId = $_instance->getRenderedChildComponentId('pLDtJr1');
    $componentTag = $_instance->getRenderedChildComponentTagName('pLDtJr1');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('pLDtJr1');
} else {
    $response = \Livewire\Livewire::mount('user.crypto-payment', []);
    $html = $response->html();
    $_instance->logRenderedChild('pLDtJr1', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?>
        <?php else: ?>
          <div class="text-center mb-[16px]">
            <a href="<?php echo e(url('dashboard/cpay')); ?>/<?php echo e($amount); ?>/<?php echo e($coin); ?>/<?php echo e(Auth::user()->id); ?>/new"
               class="inline-flex items-center gap-2 px-6 py-[14px] rounded-[12px] bg-[#4a6cf7] text-white font-medium text-[.9rem] hover:opacity-90 transition-opacity no-underline">
              <i class="fa-solid fa-wallet"></i> Pay Via Coinpayment
            </a>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <?php if((!empty($payment_mode->barcode) || $payment_mode->barcode != null) && $payment_mode->methodtype != 'currency'): ?>
          <div class="flex justify-center mb-[16px]">
            <div class="p-2 bg-white rounded-[14px] inline-block">
              <img src="<?php echo e(asset('storage/'.$payment_mode->barcode)); ?>" alt="Payment QR" class="max-w-[220px] rounded-[8px] block">
            </div>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    <?php endif; ?>

    
    <?php if($payment_mode->methodtype != 'currency'): ?>
      <?php if(in_array($payment_mode->name, ['Bitcoin', 'Litecoin', 'Ethereum', 'USDT', 'BUSD']) && $settings->deposit_option != 'manual' && !session('loan_repayment')): ?>
        
      <?php else: ?>
        <div class="mb-[16px]" x-data="{ copied: false }">
          <div class="text-[.72rem] text-[#444] uppercase tracking-[.07em] mb-[8px]"><?php echo e($payment_mode->name); ?> Address</div>
          <div class="addr-field">
            <input type="text" x-ref="walletAddr" value="<?php echo e($payment_mode->wallet_address); ?>" readonly
                   class="flex-1 bg-transparent border-none outline-none font-sora text-[.72rem] text-[#888] select-all min-w-0">
            <button @click="navigator.clipboard.writeText($refs.walletAddr.value); copied = true; setTimeout(() => copied = false, 2000)"
                    class="copy-btn flex-shrink-0">
              <i class="fa-regular fa-copy"></i>
              <span x-text="copied ? 'Copied!' : 'Copy'"></span>
            </button>
          </div>
          <?php if(!empty($payment_mode->network)): ?>
          <div class="mt-[8px]">
            <span class="net-badge"><i class="fa-solid fa-circle-nodes text-[.6rem]"></i> <?php echo e($payment_mode->network); ?></span>
          </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    <?php else: ?>
    
    <div class="mb-[16px]">
      <div class="font-medium text-[.9rem] mb-[14px]"><?php echo e($payment_mode->name); ?></div>
      <?php if($payment_mode->defaultpay == 'yes'): ?>

        
        <?php if($payment_mode->name == 'Credit Card' && $settings->credit_card_provider == 'Paystack'): ?>
        <?php $payamount = $amount * 100; ?>
        <form method="POST" action="<?php echo e(route('pay.paystack')); ?>" accept-charset="UTF-8">
          <input type="hidden" name="email" value="<?php echo e(Auth::user()->email); ?>">
          <input type="hidden" name="amount" value="<?php echo e($payamount); ?>">
          <input type="hidden" name="currency" value="<?php echo e($settings->s_currency); ?>">
          <input type="hidden" name="metadata" value="<?php echo e(json_encode(['key_name' => 'value'])); ?>">
          <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
          <button type="submit" class="w-full py-[14px] rounded-[12px] border-none bg-[#4a6cf7] text-white font-medium text-[.9rem] cursor-pointer flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
            <i class="fa-solid fa-credit-card"></i> Pay with Card
          </button>
        </form>
        <?php endif; ?>

        
        <?php if($payment_mode->name == 'Credit Card' && $settings->credit_card_provider == 'Flutterwave'): ?>
        <form method="POST" action="<?php echo e(route('paybyflutterwave')); ?>">
          <?php echo e(csrf_field()); ?>

          <input type="hidden" name="name" value="<?php echo e(Auth::user()->name); ?>" />
          <input name="email" type="hidden" value="<?php echo e(Auth::user()->email); ?>" />
          <input name="phone" type="hidden" value="<?php echo e(Auth::user()->phone); ?>" />
          <input name="amount" type="hidden" value="<?php echo e($amount); ?>" />
          <button type="submit" class="w-full py-[14px] rounded-[12px] border-none bg-[#4a6cf7] text-white font-medium text-[.9rem] cursor-pointer flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
            <i class="fa-solid fa-credit-card"></i> Pay with Card
          </button>
        </form>
        <?php endif; ?>

        
        <?php if($payment_mode->name == 'Credit Card' && $settings->credit_card_provider == 'Stripe'): ?>
        <form id="payment-form">
          <?php echo csrf_field(); ?>
          <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[10px] px-[15px] py-[14px] mb-[14px]" id="card-element"></div>
          <button id="stripesubmit" type="submit"
                  class="w-full py-[14px] rounded-[12px] border-none bg-[#4a6cf7] text-white font-medium text-[.9rem] cursor-pointer flex items-center justify-center gap-2 hover:opacity-90 transition-opacity disabled:opacity-40 disabled:cursor-not-allowed">
            <svg id="spinner" class="hidden animate-spin w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            <span id="buttontext">Pay Now</span>
          </button>
        </form>
        <div id="stripesuccess" class="hidden mt-[12px] p-[12px] rounded-[10px] bg-[rgba(0,212,124,.1)] text-grn text-center text-[.82rem] font-medium">
          Payment completed, redirecting&hellip;
        </div>
        <form id="selectform" method="POST" action="javascript:void(0)">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="amount" value="<?php echo e($amount); ?>">
        </form>
        <?php endif; ?>

        
        <?php if($payment_mode->name == 'Paypal'): ?>
          <?php if($settings->deposit_option == 'manual'): ?>
            <?php echo $__env->make('user.partials._bank-details', ['payment_mode' => $payment_mode], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php else: ?>
            <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[10px] p-[15px]">
              <?php echo $__env->make('includes.paypal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
          <?php endif; ?>
        <?php endif; ?>

        
        <?php if($payment_mode->name == 'Bank Transfer'): ?>
          <?php echo $__env->make('user.partials._bank-details', ['payment_mode' => $payment_mode], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

      <?php else: ?>
        
        <?php echo $__env->make('user.partials._bank-details', ['payment_mode' => $payment_mode], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    
    <?php
      $showProof   = false;
      $proofNote   = 'Upload your payment proof after completing the transaction.';
      $submitLabel = 'Submit Payment';
      $submitIcon  = 'fa-arrow-up-from-bracket';
      if (session('loan_repayment')) {
        $showProof   = true;
        $proofNote   = 'Upload your payment proof. Your loan installment will be updated once admin verifies this deposit.';
        $submitLabel = 'Submit Loan Payment';
      } elseif (
        (!session('loan_repayment') && $settings->deposit_option == 'auto' && $payment_mode->name == 'Bank Transfer') ||
        (!session('loan_repayment') && $settings->deposit_option == 'auto' && $payment_mode->defaultpay != 'yes')
      ) {
        $showProof = true;
      } elseif (!session('loan_repayment') && $settings->deposit_option == 'manual' && $payment_mode->name != 'Credit Card') {
        $showProof   = true;
        $submitLabel = 'Mark as Completed';
        $submitIcon  = 'fa-circle-check';
      }
    ?>

    <?php if($showProof): ?>
    <div class="border-t border-[#1e1e1e] pt-[16px]">
      <div class="text-[.72rem] text-[#444] uppercase tracking-[.07em] mb-[12px]">Upload Payment Proof</div>
      <form method="post" action="<?php echo e(route('savedeposit')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <p class="text-[.78rem] text-[#555] leading-[1.55] mb-[14px]"><?php echo e($proofNote); ?></p>
        <label for="proof-upload" class="block mb-[10px] cursor-pointer">
          <div class="border border-dashed border-[#2a2a2a] rounded-[12px] p-[20px] text-center hover:border-[rgba(74,108,247,.4)] hover:bg-[rgba(74,108,247,.02)] transition-colors">
            <i class="fa-solid fa-cloud-arrow-up text-[1.8rem] text-[#2a2a2a] block mb-[8px]"></i>
            <div class="text-[.82rem] text-[#555] mb-1">Tap to upload proof of payment</div>
            <div class="text-[.7rem] text-[#333]">PNG, JPG, PDF up to 5MB</div>
          </div>
          <input id="proof-upload" type="file" name="proof" required accept="image/*,.pdf" class="hidden"
                 onchange="document.getElementById('proof-name').textContent = this.files[0]?.name || ''">
        </label>
        <div id="proof-name" class="text-[.74rem] text-blue2 mb-[14px] min-h-[1rem]"></div>
        <input type="hidden" name="amount" value="<?php echo e($amount); ?>">
        <input type="hidden" name="paymethd_method" value="<?php echo e($payment_mode->name); ?>">
        <button type="submit"
                class="w-full py-[14px] rounded-[12px] border-none bg-[#4a6cf7] text-white font-medium text-[.9rem] cursor-pointer flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
          <i class="fa-solid <?php echo e($submitIcon); ?>"></i> <?php echo e($submitLabel); ?>

        </button>
      </form>
    </div>
    <?php endif; ?>

    <?php endif; ?> 

  </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<?php if(isset($payment_mode) && $payment_mode->methodtype == 'currency' && $payment_mode->name == 'Credit Card' && isset($settings) && $settings->credit_card_provider == 'Stripe' && $title != 'Complete Payment'): ?>
<script src="https://js.stripe.com/v3/"></script>
<script>
    var stripe = Stripe(<?php echo json_encode($settings->s_p_k, 15, 512) ?>);
    var elements = stripe.elements();
    var style = {
        base: {
            color: '#ffffff',
            fontFamily: "'DM Sans', sans-serif",
            fontSize: '14px',
            '::placeholder': { color: '#333333' }
        }
    };
    const paybtn = document.querySelector('#stripesubmit');
    paybtn.disabled = true;

    var card = elements.create("card", { style: style });
    card.mount("#card-element");

    card.on('change', function(event) {
        if (event.error) {
            Swal.fire({ icon: 'error', title: 'Card Error', text: event.error.message, background: '#0d0d0d', color: '#ffffff' });
            paybtn.disabled = true;
        } else {
            paybtn.disabled = false;
        }
    });

    var form = document.getElementById('payment-form');
    form.addEventListener('submit', function(ev) {
        paybtn.disabled = true;
        ev.preventDefault();
        document.getElementById('spinner').classList.remove('hidden');
        document.getElementById('buttontext').classList.add('hidden');

        var clientSecret = <?php echo json_encode($intent, 15, 512) ?>;
        stripe.confirmCardPayment(clientSecret, {
            payment_method: {
                card: card,
                billing_details: { name: <?php echo json_encode(Auth::user()->name, 15, 512) ?> }
            }
        }).then(function(result) {
            if (result.error) {
                Swal.fire({ icon: 'error', title: 'Payment Failed', text: 'There was an error processing your payment. Please try again from the deposit page.', background: '#0d0d0d', color: '#ffffff' });
                document.getElementById('spinner').classList.add('hidden');
                document.getElementById('buttontext').classList.remove('hidden');
                paybtn.disabled = false;
            } else if (result.paymentIntent.status === 'succeeded') {
                document.getElementById('stripesuccess').classList.remove('hidden');
                fetch(<?php echo json_encode(url('/dashboard/submit-stripe-payment'), 15, 512) ?>, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': <?php echo json_encode(csrf_token(), 15, 512) ?> },
                    body: JSON.stringify({ amount: <?php echo json_encode($amount, 15, 512) ?> })
                })
                .then(r => r.json())
                .then(data => {
                    Swal.fire({ icon: 'success', title: 'Success', text: data.success || 'Payment completed!', background: '#0d0d0d', color: '#ffffff' });
                    setTimeout(() => window.location.replace(<?php echo json_encode(route('accounthistory'), 15, 512) ?>), 3000);
                })
                .catch(() => {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Error submitting payment data.', background: '#0d0d0d', color: '#ffffff' });
                });
            }
        });
    });
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\payment.blade.php ENDPATH**/ ?>