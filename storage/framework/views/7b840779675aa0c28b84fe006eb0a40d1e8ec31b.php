<?php if($paginator->hasPages()): ?>
    <nav role="navigation" aria-label="<?php echo e(__('Pagination Navigation')); ?>" class="flex items-center justify-between gap-3 flex-wrap">

        
        <div class="text-[#555] text-[.72rem]">
            <?php if($paginator->total() > 0): ?>
                Showing <span class="text-[#aaa] font-medium"><?php echo e($paginator->firstItem()); ?></span>
                to <span class="text-[#aaa] font-medium"><?php echo e($paginator->lastItem()); ?></span>
                of <span class="text-[#aaa] font-medium"><?php echo e($paginator->total()); ?></span>
            <?php endif; ?>
        </div>

        
        <div class="flex items-center gap-1.5">
            
            <?php if($paginator->onFirstPage()): ?>
                <span aria-disabled="true" aria-label="<?php echo e(__('pagination.previous')); ?>"
                      class="inline-flex items-center justify-center h-8 min-w-8 px-2.5 rounded-[8px] bg-[#0d0d0d] border border-[#1e1e1e] text-[#333] text-[.75rem] cursor-not-allowed">
                    <i class="fa-solid fa-chevron-left text-[.7rem]"></i>
                </span>
            <?php else: ?>
                <a href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev" aria-label="<?php echo e(__('pagination.previous')); ?>"
                   class="inline-flex items-center justify-center h-8 min-w-8 px-2.5 rounded-[8px] bg-[#111] border border-[#1e1e1e] text-[#aaa] text-[.75rem] hover:border-[#2a2a2a] hover:text-white transition-colors">
                    <i class="fa-solid fa-chevron-left text-[.7rem]"></i>
                </a>
            <?php endif; ?>

            
            <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                
                <?php if(is_string($element)): ?>
                    <span aria-disabled="true"
                          class="inline-flex items-center justify-center h-8 min-w-8 px-1 text-[#444] text-[.78rem]"><?php echo e($element); ?></span>
                <?php endif; ?>

                
                <?php if(is_array($element)): ?>
                    <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page == $paginator->currentPage()): ?>
                            <span aria-current="page"
                                  class="inline-flex items-center justify-center h-8 min-w-8 px-2.5 rounded-[8px] bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.5)] text-blue2 text-[.75rem] font-medium font-sora"><?php echo e($page); ?></span>
                        <?php else: ?>
                            <a href="<?php echo e($url); ?>" aria-label="<?php echo e(__('Go to page :page', ['page' => $page])); ?>"
                               class="inline-flex items-center justify-center h-8 min-w-8 px-2.5 rounded-[8px] bg-[#111] border border-[#1e1e1e] text-[#aaa] text-[.75rem] font-sora hover:border-[#2a2a2a] hover:text-white transition-colors"><?php echo e($page); ?></a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <?php if($paginator->hasMorePages()): ?>
                <a href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next" aria-label="<?php echo e(__('pagination.next')); ?>"
                   class="inline-flex items-center justify-center h-8 min-w-8 px-2.5 rounded-[8px] bg-[#111] border border-[#1e1e1e] text-[#aaa] text-[.75rem] hover:border-[#2a2a2a] hover:text-white transition-colors">
                    <i class="fa-solid fa-chevron-right text-[.7rem]"></i>
                </a>
            <?php else: ?>
                <span aria-disabled="true" aria-label="<?php echo e(__('pagination.next')); ?>"
                      class="inline-flex items-center justify-center h-8 min-w-8 px-2.5 rounded-[8px] bg-[#0d0d0d] border border-[#1e1e1e] text-[#333] text-[.75rem] cursor-not-allowed">
                    <i class="fa-solid fa-chevron-right text-[.7rem]"></i>
                </span>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\vendor\pagination\trw.blade.php ENDPATH**/ ?>