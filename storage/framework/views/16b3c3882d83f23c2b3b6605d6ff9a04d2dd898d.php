
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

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
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.error-alert','data' => []]); ?>
<?php $component->withName('error-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

    
    <?php echo $__env->make('user.partials.ticker-tape', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <?php echo $__env->make('user.partials.quick-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="inner-page">

        
        <div class="inner-hdr">
            <a href="<?php echo e(route('loans.my')); ?>" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
            <div>
                <div class="inner-title">Apply for a Loan</div>
                <p style="font-size:.78rem;color:#555;margin-top:2px;">Choose a plan, enter your details, and preview your repayment</p>
            </div>
        </div>

        
        <?php if($errors->any()): ?>
            <div class="mb-[18px] rounded-[9px] p-[10px_12px]" style="background:rgba(255,69,96,.04);border:1px solid rgba(255,69,96,.15);">
                <ul class="list-disc list-inside space-y-1" style="font-size:.78rem;color:#ff4560;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if($plans->isEmpty()): ?>
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-8 text-center">
                <p class="text-[#444]" style="font-size:.88rem;">No loan plans are currently available. Please check back later.</p>
            </div>
        <?php else: ?>
        <div x-data="loanCalculator()" class="grid grid-cols-1 lg:grid-cols-3 gap-[18px]">

            
            <div class="lg:col-span-2 space-y-[18px]">
                <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;">Available Plans</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-[9px]">
                    <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div @click="selectPlan(<?php echo e($plan->toJson()); ?>)"
                         :class="selectedPlan && selectedPlan.id === <?php echo e($plan->id); ?> ? 'ring-2 ring-[#4a6cf7] border-[#4a6cf7]' : 'border-[#1e1e1e] hover:border-[#2a2a2a]'"
                         class="cursor-pointer rounded-[13px] bg-[#111] border p-[15px] transition-all">
                        <div class="flex items-start justify-between mb-3">
                            <h4 style="font-size:.95rem;font-weight:500;color:#fff;"><?php echo e($plan->name); ?></h4>
                            <span class="px-2 py-0.5 rounded-[20px] bg-[rgba(74,108,247,.12)] text-[#6e8efb]" style="font-size:.72rem;font-weight:500;">
                                <?php echo e($plan->interest_rate); ?>% <?php echo e(ucfirst($plan->interest_type)); ?>

                            </span>
                        </div>
                        <?php if($plan->description): ?>
                            <p style="font-size:.78rem;color:#444;margin-bottom:10px;"><?php echo e($plan->description); ?></p>
                        <?php endif; ?>
                        <div class="grid grid-cols-2 gap-2" style="font-size:.78rem;">
                            <div>
                                <span class="text-[#444]">Amount:</span>
                                <span class="text-[#aaa]"> <?php echo \App\Helpers\CurrencyHelper::formatForUser($plan->min_amount); ?> – <?php echo e(number_format($plan->max_amount)); ?></span>
                            </div>
                            <div>
                                <span class="text-[#444]">Duration:</span>
                                <span class="text-[#aaa]"> <?php echo e($plan->min_duration); ?> – <?php echo e($plan->max_duration); ?> mo</span>
                            </div>
                            <div>
                                <span class="text-[#444]">Fee:</span>
                                <span class="text-[#aaa]"> <?php echo e($plan->processing_fee); ?>%</span>
                            </div>
                            <div>
                                <span class="text-[#444]">Min Balance:</span>
                                <span class="text-[#aaa]"> <?php echo \App\Helpers\CurrencyHelper::formatForUser($plan->min_account_balance); ?></span>
                            </div>
                        </div>
                        <?php if($plan->requires_collateral): ?>
                            <div class="mt-2 text-[#f5c542]" style="font-size:.78rem;">
                                Requires <?php echo e($plan->collateral_percentage); ?>% collateral
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <div x-show="selectedPlan" x-cloak class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[18px]">
                    <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;margin-bottom:14px;">Loan Details</p>
                    <form action="<?php echo e(route('loans.store')); ?>" method="POST" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="loan_plan_id" :value="selectedPlan ? selectedPlan.id : ''">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">Loan Amount (<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>)</label>
                                <input type="number" name="amount" x-model="amount" @input.debounce.300ms="fetchPreview()"
                                       :min="selectedPlan ? selectedPlan.min_amount : 0"
                                       :max="selectedPlan ? selectedPlan.max_amount : 0"
                                       step="0.01" required
                                       style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;"
                                       onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'"
                                       :placeholder="selectedPlan ? 'Min: ' + Number(selectedPlan.min_amount).toLocaleString() : ''">
                            </div>
                            <div>
                                <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">Duration (Months)</label>
                                <input type="number" name="duration" x-model="duration" @input.debounce.300ms="fetchPreview()"
                                       :min="selectedPlan ? selectedPlan.min_duration : 1"
                                       :max="selectedPlan ? selectedPlan.max_duration : 60"
                                       required
                                       style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;"
                                       onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'"
                                       :placeholder="selectedPlan ? selectedPlan.min_duration + ' – ' + selectedPlan.max_duration + ' months' : ''">
                            </div>
                        </div>

                        <div>
                            <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">Purpose of Loan</label>
                            <textarea name="purpose" rows="3" required
                                      style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;resize:vertical;"
                                      onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'"
                                      placeholder="Describe why you need this loan..."></textarea>
                        </div>

                        <button type="submit" :disabled="!previewLoaded"
                                style="width:100%;padding:14px;border-radius:12px;font-size:.95rem;font-weight:500;border:none;cursor:pointer;transition:opacity .15s;"
                                :style="previewLoaded ? 'background:#4a6cf7;color:#fff;' : 'background:#161616;color:#2a2a2a;cursor:not-allowed;'">
                            Submit Application
                        </button>
                    </form>
                </div>
            </div>

            
            <div class="space-y-[9px]">
                <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;">Repayment Preview</p>

                
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] sticky top-4">
                    <template x-if="!selectedPlan">
                        <p class="text-center py-4 text-[#444]" style="font-size:.82rem;">Select a loan plan to see the preview.</p>
                    </template>
                    <template x-if="selectedPlan && !previewLoaded">
                        <div class="text-center py-4">
                            <p class="text-[#444]" style="font-size:.82rem;" x-show="loading">Calculating...</p>
                            <p class="text-[#444]" style="font-size:.82rem;" x-show="!loading && !previewLoaded">Enter amount and duration to see preview.</p>
                        </div>
                    </template>
                    <template x-if="selectedPlan && previewLoaded">
                        <div class="space-y-3">
                            <div class="text-center pb-3 border-b border-[#1e1e1e]">
                                <p style="font-size:.72rem;color:#444;text-transform:uppercase;letter-spacing:.07em;">Monthly Payment</p>
                                <p class="font-sora text-[#6e8efb]" style="font-size:1.6rem;font-weight:700;"><?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?><span x-text="Number(preview.monthly_payment).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2})"></span></p>
                            </div>
                            <div class="space-y-2" style="font-size:.81rem;">
                                <div class="flex justify-between py-[6px] border-b border-[#161616]">
                                    <span class="text-[#444]">Loan Amount</span>
                                    <span class="text-[#fff] font-medium"><?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?><span x-text="Number(amount).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2})"></span></span>
                                </div>
                                <div class="flex justify-between py-[6px] border-b border-[#161616]">
                                    <span class="text-[#444]">Interest (<span x-text="preview.interest_rate"></span>% <span x-text="preview.interest_type"></span>)</span>
                                    <span class="text-[#fff] font-medium"><?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?><span x-text="Number(preview.total_interest).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2})"></span></span>
                                </div>
                                <div class="flex justify-between py-[6px] border-b border-[#161616]">
                                    <span class="text-[#444]">Processing Fee</span>
                                    <span class="text-[#fff] font-medium"><?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?><span x-text="Number(preview.processing_fee).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2})"></span></span>
                                </div>
                                <div class="flex justify-between py-[6px]">
                                    <span class="text-[#aaa] font-medium">Total Repayable</span>
                                    <span class="text-[#fff] font-bold"><?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?><span x-text="Number(preview.total_repayable).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2})"></span></span>
                                </div>
                                <div class="flex justify-between py-[6px] border-t border-[#1e1e1e]">
                                    <span class="text-[#444]">Duration</span>
                                    <span class="text-[#fff] font-medium"><span x-text="duration"></span> months</span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                    <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px;">Your Account</p>
                    <div class="flex justify-between" style="font-size:.81rem;">
                        <span class="text-[#444]">Balance</span>
                        <span class="text-[#6e8efb] font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser(Auth::user()->account_bal); ?></span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
    function loanCalculator() {
        return {
            selectedPlan: null,
            amount: '',
            duration: '',
            preview: {},
            previewLoaded: false,
            loading: false,

            selectPlan(plan) {
                this.selectedPlan = plan;
                this.amount = '';
                this.duration = '';
                this.preview = {};
                this.previewLoaded = false;
            },

            async fetchPreview() {
                if (!this.selectedPlan || !this.amount || !this.duration) {
                    this.previewLoaded = false;
                    return;
                }
                this.loading = true;
                try {
                    const resp = await fetch('<?php echo e(route("loans.calculate")); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            loan_plan_id: this.selectedPlan.id,
                            amount: this.amount,
                            duration: this.duration,
                        }),
                    });
                    if (resp.ok) {
                        this.preview = await resp.json();
                        this.previewLoaded = true;
                    } else {
                        this.previewLoaded = false;
                    }
                } catch (e) {
                    this.previewLoaded = false;
                }
                this.loading = false;
            }
        }
    }
    </script>
    <?php endif; ?>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\loans\apply.blade.php ENDPATH**/ ?>