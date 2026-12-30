
<?php
    $currentType = $currentType ?? 'all';
    $currentStatus = $currentStatus ?? 'all';
    $currentDemo = $currentDemo ?? 'all';
    $currentSearch = $currentSearch ?? '';
    $baseUrl = $baseUrl ?? request()->url();
    $stats = $stats ?? [];
?>

<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden" x-data="{ showAdvanced: false }">
    
    <div class="px-[18px] py-3 border-b border-[#1e1e1e] flex items-center justify-between">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-filter text-[.8rem] text-[#444]"></i>
            <span class="text-[.88rem] font-semibold text-white">Filters</span>
        </div>
        <button @click="showAdvanced = !showAdvanced"
                class="text-[.75rem] text-blue2 hover:text-[#6e8efb] font-medium transition-colors"
                :aria-expanded="showAdvanced"
                aria-controls="advanced-filters">
            <span x-text="showAdvanced ? 'Less Filters' : 'More Filters'"></span>
        </button>
    </div>

    <form method="GET" action="<?php echo e($baseUrl); ?>" class="p-4 space-y-3">
        
        <div role="group" aria-label="Trade type filter">
            <p class="text-[10px] text-[#444] uppercase tracking-[.07em] font-medium mb-2">TYPE</p>
            <div class="flex flex-wrap gap-[6px]">
                <?php $__currentLoopData = ['all' => 'All', 'binary' => 'Binary', 'spot' => 'Spot']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="submit" name="type" value="<?php echo e($val); ?>"
                            class="px-3 py-1.5 text-[.75rem] font-medium rounded-[20px] transition-colors
                            <?php echo e($currentType === $val ? 'bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.5)] text-blue2' : 'bg-[#1a1a1a] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa]'); ?>"
                            aria-pressed="<?php echo e($currentType === $val ? 'true' : 'false'); ?>">
                        <?php echo e($label); ?>

                        <?php if(isset($stats[$val . '_count'])): ?>
                            <span class="ml-1 opacity-70">(<?php echo e($stats[$val . '_count']); ?>)</span>
                        <?php endif; ?>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="status" value="<?php echo e($currentStatus); ?>">
                <input type="hidden" name="demo" value="<?php echo e($currentDemo); ?>">
                <input type="hidden" name="search" value="<?php echo e($currentSearch); ?>">
            </div>
        </div>

        
        <div role="group" aria-label="Status filter">
            <p class="text-[10px] text-[#444] uppercase tracking-[.07em] font-medium mb-2">STATUS</p>
            <div class="flex flex-wrap gap-[6px]">
                <?php $__currentLoopData = ['all' => 'All', 'open' => 'Open', 'closed' => 'Closed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="submit" name="status" value="<?php echo e($val); ?>"
                            class="px-3 py-1.5 text-[.75rem] font-medium rounded-[20px] transition-colors
                            <?php echo e($currentStatus === $val ? 'bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.5)] text-blue2' : 'bg-[#1a1a1a] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa]'); ?>"
                            aria-pressed="<?php echo e($currentStatus === $val ? 'true' : 'false'); ?>">
                        <?php echo e($label); ?>

                        <?php if(isset($stats[$val . '_count'])): ?>
                            <span class="ml-1 opacity-70">(<?php echo e($stats[$val . '_count']); ?>)</span>
                        <?php endif; ?>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="type" value="<?php echo e($currentType); ?>">
                <input type="hidden" name="demo" value="<?php echo e($currentDemo); ?>">
                <input type="hidden" name="search" value="<?php echo e($currentSearch); ?>">
            </div>
        </div>

        
        <div x-show="showAdvanced" x-cloak x-transition id="advanced-filters" class="space-y-3 pt-2 border-t border-[#1e1e1e]">
            
            <div role="group" aria-label="Demo or live filter">
                <p class="text-[10px] text-[#444] uppercase tracking-[.07em] font-medium mb-2">MODE</p>
                <div class="flex flex-wrap gap-[6px]">
                    <?php $__currentLoopData = ['all' => 'All', 'live' => 'Live', 'demo' => 'Demo']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="submit" name="demo" value="<?php echo e($val); ?>"
                                class="px-3 py-1.5 text-[.75rem] font-medium rounded-[20px] transition-colors
                                <?php echo e($currentDemo === $val ? 'bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.5)] text-blue2' : 'bg-[#1a1a1a] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa]'); ?>"
                                aria-pressed="<?php echo e($currentDemo === $val ? 'true' : 'false'); ?>">
                            <?php echo e($label); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <input type="hidden" name="type" value="<?php echo e($currentType); ?>">
                    <input type="hidden" name="status" value="<?php echo e($currentStatus); ?>">
                    <input type="hidden" name="search" value="<?php echo e($currentSearch); ?>">
                </div>
            </div>

            
            <div>
                <label for="trade-search" class="text-[10px] text-[#444] uppercase tracking-[.07em] font-medium mb-2 block">SEARCH ASSET</label>
                <div class="relative">
                    <input type="text" id="trade-search" name="search" value="<?php echo e($currentSearch); ?>"
                           placeholder="Search by name or symbol..."
                           class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[10px] pl-9 pr-3 py-2 text-[.88rem] text-white placeholder-[#333] focus:outline-none focus:border-[#2a2a2a]" />
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-[.75rem] text-[#444]"></i>
                    </div>
                    <input type="hidden" name="type" value="<?php echo e($currentType); ?>">
                    <input type="hidden" name="status" value="<?php echo e($currentStatus); ?>">
                    <input type="hidden" name="demo" value="<?php echo e($currentDemo); ?>">
                </div>
            </div>

            
            <button type="submit" class="w-full bg-[#4a6cf7] hover:opacity-90 text-white rounded-[12px] py-[14px] text-[.88rem] font-medium transition-opacity">
                Apply Filters
            </button>
        </div>
    </form>

    
    <?php if($currentType !== 'all' || $currentStatus !== 'all' || $currentDemo !== 'all' || $currentSearch): ?>
        <div class="px-4 pb-3 flex flex-wrap gap-[6px]" role="list" aria-label="Active filters">
            <?php if($currentType !== 'all'): ?>
                <a href="<?php echo e($baseUrl); ?>?<?php echo e(http_build_query(array_merge(request()->except('type'), ['type' => 'all']))); ?>"
                   class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[rgba(74,108,247,.1)] text-blue2 text-[.72rem] font-medium hover:bg-[rgba(74,108,247,.2)] transition-colors no-underline"
                   role="listitem">
                    Type: <?php echo e(ucfirst($currentType)); ?>

                    <i class="fa-solid fa-xmark text-[.65rem]"></i>
                </a>
            <?php endif; ?>
            <?php if($currentStatus !== 'all'): ?>
                <a href="<?php echo e($baseUrl); ?>?<?php echo e(http_build_query(array_merge(request()->except('status'), ['status' => 'all']))); ?>"
                   class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[rgba(74,108,247,.1)] text-blue2 text-[.72rem] font-medium hover:bg-[rgba(74,108,247,.2)] transition-colors no-underline"
                   role="listitem">
                    Status: <?php echo e(ucfirst($currentStatus)); ?>

                    <i class="fa-solid fa-xmark text-[.65rem]"></i>
                </a>
            <?php endif; ?>
            <?php if($currentDemo !== 'all'): ?>
                <a href="<?php echo e($baseUrl); ?>?<?php echo e(http_build_query(array_merge(request()->except('demo'), ['demo' => 'all']))); ?>"
                   class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[rgba(74,108,247,.1)] text-blue2 text-[.72rem] font-medium hover:bg-[rgba(74,108,247,.2)] transition-colors no-underline"
                   role="listitem">
                    Mode: <?php echo e(ucfirst($currentDemo)); ?>

                    <i class="fa-solid fa-xmark text-[.65rem]"></i>
                </a>
            <?php endif; ?>
            <?php if($currentSearch): ?>
                <a href="<?php echo e($baseUrl); ?>?<?php echo e(http_build_query(array_merge(request()->except('search'), ['search' => '']))); ?>"
                   class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[rgba(74,108,247,.1)] text-blue2 text-[.72rem] font-medium hover:bg-[rgba(74,108,247,.2)] transition-colors no-underline"
                   role="listitem">
                    "<?php echo e($currentSearch); ?>"
                    <i class="fa-solid fa-xmark text-[.65rem]"></i>
                </a>
            <?php endif; ?>
            <a href="<?php echo e($baseUrl); ?>"
               class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[rgba(255,69,96,.1)] text-red2 text-[.72rem] font-medium hover:bg-[rgba(255,69,96,.2)] transition-colors no-underline"
               role="listitem">
                Clear All
            </a>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\trade-filters.blade.php ENDPATH**/ ?>