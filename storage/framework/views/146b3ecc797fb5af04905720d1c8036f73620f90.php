
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

<div class="inner-page">


<div class="inner-hdr">
  <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
  <div class="inner-title">Markets</div>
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


<?php
  $allClasses = ['crypto'=>'Crypto','forex'=>'Forex','stock'=>'Stocks','etf'=>'ETFs','index'=>'Indices'];
  $currentClass = request('class', 'all');
  $gainPct = $topGainer && $topGainer->price_change_pct_24h !== null ? number_format($topGainer->price_change_pct_24h, 2).'%' : '—';
  $losePct = $topLoser && $topLoser->price_change_pct_24h !== null ? number_format($topLoser->price_change_pct_24h, 2).'%' : '—';
?>

<div class="grid grid-cols-3 gap-[9px] mb-[14px]">
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[13px] text-center">
    <div class="text-[#444] text-[.63rem] uppercase tracking-[.07em] mb-[4px]">Total Assets</div>
    <div class="font-sora font-bold text-[1.1rem] text-blue2"><?php echo e($totalAssets); ?></div>
    <div class="text-[#333] text-[.62rem] mt-[2px]"><?php echo e($classCounts->count()); ?> classes</div>
  </div>
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[13px] text-center">
    <div class="text-[#444] text-[.63rem] uppercase tracking-[.07em] mb-[4px]">Top Gainer</div>
    <div class="font-sora font-bold text-[.95rem] text-grn truncate"><?php echo e($topGainer ? $topGainer->symbol : '—'); ?></div>
    <div class="text-grn text-[.62rem] mt-[2px]">+<?php echo e($gainPct); ?></div>
  </div>
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[13px] text-center">
    <div class="text-[#444] text-[.63rem] uppercase tracking-[.07em] mb-[4px]">Top Loser</div>
    <div class="font-sora font-bold text-[.95rem] text-red2 truncate"><?php echo e($topLoser ? $topLoser->symbol : '—'); ?></div>
    <div class="text-red2 text-[.62rem] mt-[2px]"><?php echo e($losePct); ?></div>
  </div>
</div>


<form method="GET" action="<?php echo e(route('user.trades.markets')); ?>" class="mb-[10px]">
  <?php if($currentClass !== 'all'): ?>
    <input type="hidden" name="class" value="<?php echo e($currentClass); ?>">
  <?php endif; ?>
  <div class="relative">
    <i class="fa-solid fa-magnifying-glass absolute left-[13px] top-1/2 -translate-y-1/2 text-[#333] text-[.75rem] pointer-events-none"></i>
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search by name or symbol…"
           class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] pl-[36px] pr-[13px] py-[11px] text-[.82rem] text-white outline-none focus:border-[rgba(74,108,247,.4)] transition-colors">
    <?php if(request('search')): ?>
      <a href="<?php echo e(route('user.trades.markets', $currentClass !== 'all' ? ['class' => $currentClass] : [])); ?>"
         class="absolute right-[11px] top-1/2 -translate-y-1/2 text-[#444] hover:text-[#888] text-[.75rem]">
        <i class="fa-solid fa-xmark"></i>
      </a>
    <?php endif; ?>
  </div>
</form>


<div class="flex gap-[7px] overflow-x-auto pb-[2px] mb-[12px] hide-scroll">
  <a href="<?php echo e(route('user.trades.markets', request()->except('class'))); ?>"
     class="flex-shrink-0 px-[13px] py-[7px] rounded-[8px] text-[.78rem] font-medium border transition-colors <?php echo e($currentClass === 'all' ? 'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.4)] text-blue2' : 'bg-[#111] border-[#1e1e1e] text-[#444] hover:text-[#888]'); ?>">
    All <span class="ml-[4px] text-[.65rem]"><?php echo e($totalAssets); ?></span>
  </a>
  <?php $__currentLoopData = $allClasses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <?php $cnt = $classCounts[$key] ?? 0; ?>
  <?php if($cnt > 0): ?>
  <a href="<?php echo e(route('user.trades.markets', array_merge(request()->except('class'), ['class' => $key]))); ?>"
     class="flex-shrink-0 px-[13px] py-[7px] rounded-[8px] text-[.78rem] font-medium border transition-colors <?php echo e($currentClass === $key ? 'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.4)] text-blue2' : 'bg-[#111] border-[#1e1e1e] text-[#444] hover:text-[#888]'); ?>">
    <?php echo e($lbl); ?> <span class="ml-[4px] text-[.65rem]"><?php echo e($cnt); ?></span>
  </a>
  <?php endif; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<?php if($assets->count() > 0): ?>
<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
  <?php $__currentLoopData = $assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <?php
    $chg = $asset->price_change_pct_24h;
    $up  = $chg !== null && $chg >= 0;
    $chgTxt = $chg !== null ? ($up ? '+' : '').number_format($chg, 2).'%' : '—';
  ?>
  <a href="<?php echo e(route('trade', ['asset' => $asset->id])); ?>"
     class="flex items-center justify-between px-[15px] py-[13px] border-b border-[#1a1a1a] last:border-b-0 hover:bg-white/[.015] transition-colors no-underline">

    
    <div class="flex items-center gap-[11px] min-w-0">
      <?php if($asset->logo_url): ?>
        <img src="<?php echo e($asset->logo_url); ?>" alt="<?php echo e($asset->symbol); ?>"
             class="w-[36px] h-[36px] rounded-full object-cover bg-[#1a1a1a] flex-shrink-0" loading="lazy">
      <?php else: ?>
        <div class="w-[36px] h-[36px] rounded-full bg-[#1a1a1a] border border-[#1e1e1e] flex items-center justify-center font-sora font-bold text-[.72rem] text-[#555] flex-shrink-0">
          <?php echo e(strtoupper(substr($asset->symbol ?? $asset->name, 0, 2))); ?>

        </div>
      <?php endif; ?>
      <div class="min-w-0">
        <div class="font-medium text-[.86rem] truncate"><?php echo e($asset->name); ?></div>
        <div class="flex items-center gap-[6px] mt-[2px]">
          <?php if($asset->symbol): ?>
            <span class="text-[#444] text-[.69rem]"><?php echo e($asset->symbol); ?></span>
          <?php endif; ?>
          <span class="px-[5px] py-[1px] rounded-[4px] bg-[#1a1a1a] border border-[#1e1e1e] text-[#333] text-[.6rem] capitalize"><?php echo e($asset->asset_class ?? 'asset'); ?></span>
        </div>
      </div>
    </div>

    
    <div class="text-right flex-shrink-0 ml-[10px]">
      <div class="font-sora font-medium text-[.86rem]">
        <?php echo e($asset->price ? \App\Helpers\CurrencyHelper::formatForUser($asset->price) : '—'); ?>

      </div>
      <div class="text-[.7rem] font-medium mt-[2px] <?php echo e($chg === null ? 'text-[#333]' : ($up ? 'text-grn' : 'text-red2')); ?>">
        <?php if($chg !== null): ?><i class="fa-solid <?php echo e($up ? 'fa-caret-up' : 'fa-caret-down'); ?> mr-[2px]"></i><?php endif; ?>
        <?php echo e($chgTxt); ?>

      </div>
    </div>

  </a>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php else: ?>


<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] py-[50px] px-[20px] text-center">
  <div class="w-[52px] h-[52px] rounded-full bg-[#1a1a1a] flex items-center justify-center mx-auto mb-[14px]">
    <i class="fa-solid fa-chart-bar text-[#222] text-[1.2rem]"></i>
  </div>
  <div class="font-medium text-[.92rem] mb-[6px]">No assets found</div>
  <div class="text-[#444] text-[.78rem] mb-[18px]">
    <?php if(request()->hasAny(['class','search'])): ?>
      No assets match your filter. Try a different search.
    <?php else: ?>
      No active trading assets available right now.
    <?php endif; ?>
  </div>
  <?php if(request()->hasAny(['class','search'])): ?>
    <a href="<?php echo e(route('user.trades.markets')); ?>"
       class="inline-flex items-center gap-[7px] px-[18px] py-[10px] rounded-[10px] bg-[#4a6cf7] text-white text-[.82rem] font-medium no-underline hover:opacity-90 transition-opacity">
      <i class="fa-solid fa-arrow-left text-[.75rem]"></i> View All Assets
    </a>
  <?php endif; ?>
</div>

<?php endif; ?>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\markets.blade.php ENDPATH**/ ?>