
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

<style>
.card-inp {
    width: 100%;
    background: #1a1a1a !important;
    border: 1px solid #333 !important;
    border-radius: 9px;
    padding: 10px 14px;
    color: #e5e7eb !important;
    font-size: .85rem;
    box-sizing: border-box;
    outline: none;
}
.card-inp::placeholder { color: #555; }
.card-inp:focus { border-color: #4a6cf7 !important; box-shadow: none; }
.card-inp:-webkit-autofill,
.card-inp:-webkit-autofill:hover,
.card-inp:-webkit-autofill:focus {
    -webkit-box-shadow: 0 0 0 1000px #1a1a1a inset !important;
    -webkit-text-fill-color: #e5e7eb !important;
    caret-color: #e5e7eb;
}
</style>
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
        <a href="<?php echo e(route('cards.index')); ?>" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
        <div>
            <div class="inner-title">Apply for a Card</div>
            <p style="font-size:.78rem;color:#555;margin-top:2px;">Choose a card type and fill in your details</p>
        </div>
    </div>

    <?php if($errors->any()): ?>
        <div class="mb-4 rounded-[9px] p-[10px_12px]" style="background:rgba(255,69,96,.04);border:1px solid rgba(255,69,96,.15);">
            <ul class="list-disc list-inside space-y-1" style="font-size:.78rem;color:#ff4560;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if($cardTypes->isEmpty()): ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-8 text-center">
            <p class="text-[#444]" style="font-size:.88rem;">No card types are currently available. Please check back later.</p>
        </div>
    <?php else: ?>
        <div x-data="{
            selectedType: null,
            isPhysical: false,
            selectCard(id, type, fee, name) {
                this.selectedType = id;
                this.isPhysical   = (type === 'physical');
            }
        }">
            
            <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;margin-bottom:12px;">Select a Card Type</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-[9px] mb-6">
                <?php $__currentLoopData = $cardTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div @click="selectCard(<?php echo e($ct->id); ?>, '<?php echo e($ct->type); ?>', <?php echo e($ct->fee); ?>, '<?php echo e($ct->name); ?>')"
                     :class="selectedType === <?php echo e($ct->id); ?> ? 'ring-2 ring-[#4a6cf7] border-[#4a6cf7]' : 'border-[#1e1e1e] hover:border-[#333]'"
                     style="background:linear-gradient(135deg,#0f1726 0%,#1a2040 100%);border-radius:13px;padding:18px;cursor:pointer;transition:all .2s;">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
                        <div>
                            <p style="font-size:.9rem;font-weight:600;color:#fff;"><?php echo e($ct->name); ?></p>
                            <p style="font-size:.72rem;color:#6b7280;margin-top:2px;"><?php echo e($ct->network); ?> · <?php echo e(ucfirst($ct->type)); ?></p>
                        </div>
                        <span style="font-size:.72rem;font-weight:600;color:#6e8efb;background:rgba(74,108,247,.12);padding:3px 10px;border-radius:20px;">
                            <?php if($ct->fee > 0): ?> <?php echo \App\Helpers\CurrencyHelper::formatForUser($ct->fee); ?> fee <?php else: ?> Free <?php endif; ?>
                        </span>
                    </div>
                    <?php if($ct->description): ?>
                        <p style="font-size:.78rem;color:#4b5563;"><?php echo e($ct->description); ?></p>
                    <?php endif; ?>
                    <?php if($ct->type === 'physical' && $ct->delivery_days): ?>
                        <p style="font-size:.72rem;color:#6b7280;margin-top:8px;">
                            <svg style="width:11px;height:11px;display:inline;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
                            Delivery: ~<?php echo e($ct->delivery_days); ?> days
                        </p>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <form action="<?php echo e(route('cards.store')); ?>" method="POST"
                  x-show="selectedType !== null"
                  x-transition:enter="transition ease-out duration-200"
                  x-transition:enter-start="opacity-0 translate-y-2"
                  x-transition:enter-end="opacity-100 translate-y-0"
                  style="display:none;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="card_type_id" :value="selectedType">

                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-5 space-y-4">
                    <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;">Card Details</p>

                    <div>
                        <label style="font-size:.78rem;color:#6b7280;display:block;margin-bottom:6px;">Card Holder Name</label>
                        <input type="text" name="card_holder" class="card-inp"
                               value="<?php echo e(old('card_holder', auth()->user()->name . ' ' . auth()->user()->l_name)); ?>"
                               placeholder="JOHN DOE" required>
                    </div>

                    
                    <div x-show="isPhysical" x-transition class="space-y-3">
                        <p style="font-size:.78rem;color:#6b7280;">Shipping Address</p>
                        <input type="text" name="shipping_address[line1]" class="card-inp"
                               value="<?php echo e(old('shipping_address.line1')); ?>"
                               placeholder="Street address" :required="isPhysical">
                        <div class="grid grid-cols-2 gap-3">
                            <input type="text" name="shipping_address[city]" class="card-inp"
                                   value="<?php echo e(old('shipping_address.city')); ?>"
                                   placeholder="City" :required="isPhysical">
                            <input type="text" name="shipping_address[postcode]" class="card-inp"
                                   value="<?php echo e(old('shipping_address.postcode')); ?>"
                                   placeholder="Postcode" :required="isPhysical">
                        </div>
                        <input type="text" name="shipping_address[country]" class="card-inp"
                               value="<?php echo e(old('shipping_address.country', auth()->user()->country)); ?>"
                               placeholder="Country" :required="isPhysical">
                    </div>

                    <button type="submit"
                            style="width:100%;padding:12px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.85rem;font-weight:600;border:none;cursor:pointer;"
                            onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                        Submit Application
                    </button>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\cards\apply.blade.php ENDPATH**/ ?>