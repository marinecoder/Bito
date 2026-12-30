<div x-data
     @open-invest.window="window.livewire.find('<?php echo e($_instance->id); ?>').call('loadProperty', $event.detail.id)">
    <?php if(isset($property)): ?>
    <div class="space-y-4">
        
        <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[11px] p-4">
            <div class="font-semibold text-[.9rem] mb-1"><?php echo e($property->name); ?></div>
            <div class="text-[#555] text-[.72rem] flex items-center gap-1 mb-3">
                <i class="fa-solid fa-location-dot"></i><?php echo e($property->location); ?>

            </div>
            <div class="grid grid-cols-3 gap-2 text-center">
                <div>
                    <div class="font-semibold text-[.82rem]"><?php echo e($property->property_value); ?></div>
                    <div class="text-[#444] text-[.62rem] mt-0.5">Value</div>
                </div>
                <div>
                    <div class="font-semibold text-[.82rem] text-[#00d47c]"><?php echo e($property->roi_percentage); ?>% APY</div>
                    <div class="text-[#444] text-[.62rem] mt-0.5">Return</div>
                </div>
                <div>
                    <div class="font-semibold text-[.82rem]"><?php echo e($property->expiration_days); ?> days</div>
                    <div class="text-[#444] text-[.62rem] mt-0.5">Duration</div>
                </div>
            </div>
        </div>

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[9px] p-3 flex items-center justify-between">
            <span class="text-[#666] text-[.78rem]">Available Balance</span>
            <span class="font-semibold text-[.85rem]">$<?php echo e(number_format($balance, 2)); ?></span>
        </div>

        
        <?php if($feedback): ?>
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-[.78rem] rounded-[9px] px-3 py-2">
                <?php echo e($feedback); ?>

            </div>
        <?php endif; ?>

        
        <div>
            <label class="text-[#666] text-[.78rem] mb-1 block">
                Investment Amount (min $<?php echo e(number_format($property->min_investment, 2)); ?> — max $<?php echo e(number_format($property->max_investment, 2)); ?>)
            </label>
            <input wire:model.lazy="amount" type="number"
                   min="<?php echo e($property->min_investment); ?>" max="<?php echo e($property->max_investment); ?>" step="0.01"
                   placeholder="Enter amount in USD"
                   class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-4 py-3 text-[.88rem] text-white focus:outline-none focus:border-[#4a6cf7]"/>
        </div>

        
        <div class="flex gap-2 flex-wrap">
            <?php $__currentLoopData = [500, 1000, 2500, 5000]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $preset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($preset >= $property->min_investment && $preset <= $property->max_investment): ?>
                    <button wire:click="$set('amount', <?php echo e($preset); ?>)" type="button"
                            class="px-3 py-1.5 bg-[#1a1a1a] border border-[#2a2a2a] rounded-[7px] text-[.74rem] text-[#aaa] hover:border-[#4a6cf7] hover:text-white transition-colors">
                        $<?php echo e(number_format($preset)); ?>

                    </button>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <?php if($amount > 0 && $property->token_price > 0): ?>
            <div class="text-[.74rem] text-[#666]">
                ≈ <span class="text-white font-medium"><?php echo e(number_format(floor($amount / $property->token_price))); ?></span> tokens
                at $<?php echo e(number_format($property->token_price, 2)); ?>/token
            </div>
        <?php endif; ?>

        
        <button wire:click="invest" type="button"
                class="w-full py-[13px] rounded-[9px] border-none bg-[#4a6cf7] text-white font-semibold text-[.9rem] flex items-center justify-center gap-2 cursor-pointer hover:opacity-[.88] disabled:opacity-50 disabled:cursor-not-allowed transition-opacity"
                wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="invest"><i class="fa-solid fa-coins"></i> Invest Now</span>
            <span wire:loading wire:target="invest" class="flex items-center gap-2">
                <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Processing...
            </span>
        </button>
    </div>
    <?php else: ?>
        <div class="text-center text-[#555] text-[.82rem] py-8">Select a property to invest.</div>
    <?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\livewire\user\real-estate-invest.blade.php ENDPATH**/ ?>