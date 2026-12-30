


<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">NFTs Owned</div>
        <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e($ownedNfts->count()); ?></div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Estimated Value</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalNftValue); ?></div>
    </div>
    <div class="col-span-2 bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Listed for Sale</div>
        <div class="font-sora font-bold text-[1.2rem] text-grn"><?php echo e($ownedNfts->where('status', 'listed')->count()); ?></div>
    </div>
</div>

<?php if($ownedNfts->count() > 0): ?>
    <div class="grid grid-cols-2 gap-[9px]">
        <?php $__currentLoopData = $ownedNfts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nft): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('user.nfts.show', $nft->id)); ?>" class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden active:opacity-80 transition-opacity">
                <div class="aspect-square bg-[#1a1a1a] overflow-hidden">
                    <?php if($nft->image): ?>
                        <img src="<?php echo e(asset('storage/app/public/' . $nft->image)); ?>" alt="<?php echo e($nft->name); ?>" class="w-full h-full object-cover" loading="lazy">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fa-solid fa-gem text-[#333] text-[1.5rem]"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="p-[10px]">
                    <div class="flex items-start justify-between gap-1 mb-1.5">
                        <span class="text-[.8rem] font-medium text-white truncate"><?php echo e($nft->name); ?></span>
                        <span class="px-1.5 py-0.5 text-[.6rem] font-semibold rounded-full shrink-0 <?php echo e($nft->status === 'listed' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[#1a1a1a] text-[#444]'); ?>">
                            <?php echo e(ucfirst($nft->status)); ?>

                        </span>
                    </div>
                    <div class="font-sora font-semibold text-[.88rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($nft->price); ?></div>
                    <?php if($nft->category): ?><div class="text-[.68rem] text-[#444] mt-0.5"><?php echo e($nft->category); ?></div><?php endif; ?>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <?php echo $__env->make('user.trades.partials.empty-state', [
        'icon' => 'gem',
        'title' => 'No NFTs in collection',
        'message' => 'You don\'t own any NFTs yet. Browse the gallery or mint your own.',
        'actionUrl' => route('nft.gallery'),
        'actionLabel' => 'Browse Gallery',
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\portfolio-tab-nfts.blade.php ENDPATH**/ ?>