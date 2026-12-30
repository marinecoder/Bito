
<?php $__env->startSection('title', 'Manage Users'); ?>
<?php $__env->startSection('content'); ?>

<?php
    $sort    = $sort ?? 'id';
    $dir     = $dir ?? 'desc';
    $perPage = $perPage ?? 10;
    $q       = $q ?? '';
?>

<div x-data="{
        showAddUser: false,
        showTrading: false,
        showTopup: false,
        selected: [],
        toggleAll(e) { this.selected = e.target.checked ? Array.from(document.querySelectorAll('.row-check')).map(el => el.value) : []; },
    }">

    
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.page-header','data' => ['title' => ''.e($settings->site_name).' Users','subtitle' => 'Manage all registered users']]); ?>
<?php $component->withName('admin.page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['title' => ''.e($settings->site_name).' Users','subtitle' => 'Manage all registered users']); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <div class="flex items-center gap-2">
                <template x-if="selected.length > 0">
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-content-muted" x-text="selected.length + ' selected'"></span>
                        <button type="button" @click="document.getElementById('bulk-delete-form').submit()"
                            class="inline-flex items-center gap-1.5 bg-danger text-content-inverse hover:bg-danger/80 rounded-lg px-3 py-1.5 text-xs font-medium transition-colors">
                            Delete
                        </button>
                        <button type="button" @click="document.getElementById('bulk-clear-form').submit()"
                            class="inline-flex items-center gap-1.5 bg-warning text-content-inverse hover:bg-warning/80 rounded-lg px-3 py-1.5 text-xs font-medium transition-colors">
                            Clear Account
                        </button>
                        <button type="button" @click="showTrading = true"
                            class="inline-flex items-center gap-1.5 bg-info text-content-inverse hover:bg-info/80 rounded-lg px-3 py-1.5 text-xs font-medium transition-colors">
                            Add ROI
                        </button>
                        <button type="button" @click="showTopup = true"
                            class="inline-flex items-center gap-1.5 bg-info text-content-inverse hover:bg-info/80 rounded-lg px-3 py-1.5 text-xs font-medium transition-colors">
                            Topup
                        </button>
                    </div>
                </template>
                <template x-if="selected.length === 0">
                    <div class="flex items-center gap-2">
                        <a href="<?php echo e(route('emailservices')); ?>" class="inline-flex items-center gap-1.5 bg-surface-alt text-content hover:bg-surface-alt/80 rounded-lg px-3 py-1.5 text-xs font-medium transition-colors border border-border">
                            Send Message
                        </a>
                        <button @click="showAddUser = true" type="button"
                            class="inline-flex items-center gap-1.5 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-3 py-1.5 text-xs font-medium transition-colors">
                            New User
                        </button>
                    </div>
                </template>
            </div>
         <?php $__env->endSlot(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

    <div class="mt-6">
        
        <form method="GET" action="<?php echo e(route('manageusers')); ?>" class="mb-4 flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="relative max-w-sm flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-content-muted" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                <input name="q" type="search" value="<?php echo e($q); ?>" placeholder="Search by name, username or email..."
                    class="w-full pl-10 pr-4 py-2 bg-surface-card border border-border rounded-lg text-sm text-content placeholder:text-content-muted focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
            </div>
            <select name="per_page" onchange="this.form.submit()"
                class="bg-surface-card border border-border rounded-lg px-3 py-1.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                <?php $__currentLoopData = [10, 20, 50, 100, 200]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($opt); ?>" @selected($perPage == $opt)><?php echo e($opt); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select name="sort" onchange="this.form.submit()"
                class="bg-surface-card border border-border rounded-lg px-3 py-1.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                <option value="id"         @selected($sort === 'id')>ID</option>
                <option value="name"       @selected($sort === 'name')>Name</option>
                <option value="email"      @selected($sort === 'email')>Email</option>
                <option value="created_at" @selected($sort === 'created_at')>Sign up date</option>
            </select>
            <select name="dir" onchange="this.form.submit()"
                class="bg-surface-card border border-border rounded-lg px-3 py-1.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                <option value="desc" @selected($dir === 'desc')>Descending</option>
                <option value="asc"  @selected($dir === 'asc')>Ascending</option>
            </select>
            <button type="submit"
                class="inline-flex items-center gap-1.5 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                Apply
            </button>
        </form>

        
        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.table-card','data' => []]); ?>
<?php $component->withName('admin.table-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-surface-alt text-left">
                        <th class="px-4 py-3 font-medium text-content-muted uppercase text-xs tracking-wider whitespace-nowrap">
                            <input type="checkbox" @change="toggleAll($event)" class="rounded border-border text-primary focus:ring-primary/30" />
                        </th>
                        <th class="px-4 py-3 font-medium text-content-muted uppercase text-xs tracking-wider">Client Name</th>
                        <th class="px-4 py-3 font-medium text-content-muted uppercase text-xs tracking-wider">Username</th>
                        <th class="px-4 py-3 font-medium text-content-muted uppercase text-xs tracking-wider">Email</th>
                        <th class="px-4 py-3 font-medium text-content-muted uppercase text-xs tracking-wider">Phone</th>
                        <th class="px-4 py-3 font-medium text-content-muted uppercase text-xs tracking-wider">Status</th>
                        <th class="px-4 py-3 font-medium text-content-muted uppercase text-xs tracking-wider">Registered</th>
                        <th class="px-4 py-3 font-medium text-content-muted uppercase text-xs tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-surface-alt/50 transition-colors">
                            <td class="px-4 py-3 align-middle">
                                <input type="checkbox" class="row-check rounded border-border text-primary focus:ring-primary/30"
                                    value="<?php echo e($user->id); ?>" x-model="selected" />
                            </td>
                            <td class="px-4 py-3 text-content font-medium"><?php echo e($user->name); ?></td>
                            <td class="px-4 py-3 text-content-secondary"><?php echo e($user->username); ?></td>
                            <td class="px-4 py-3 text-content-secondary"><?php echo e($user->email); ?></td>
                            <td class="px-4 py-3 text-content-secondary"><?php echo e($user->phone); ?></td>
                            <td class="px-4 py-3">
                                <?php if($user->status == 'active'): ?>
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.badge','data' => ['type' => 'success']]); ?>
<?php $component->withName('admin.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['type' => 'success']); ?><?php echo e($user->status); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                <?php else: ?>
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.badge','data' => ['type' => 'danger']]); ?>
<?php $component->withName('admin.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['type' => 'danger']); ?><?php echo e($user->status); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-content-secondary whitespace-nowrap"><?php echo e(optional($user->created_at)->diffForHumans()); ?></td>
                            <td class="px-4 py-3">
                                <a href="<?php echo e(route('viewuser', $user->id)); ?>"
                                    class="inline-flex items-center gap-1.5 bg-secondary text-secondary-foreground hover:bg-secondary-hover rounded-lg px-3 py-1.5 text-xs font-medium transition-colors">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-content-muted">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

        
        <div class="mt-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="text-xs text-content-muted">
                Showing <?php echo e($users->firstItem() ?? 0); ?>–<?php echo e($users->lastItem() ?? 0); ?> of <?php echo e($users->total()); ?>

            </div>
            <?php if($users->hasPages()): ?>
                <nav class="inline-flex items-center gap-1" aria-label="Pagination">
                    
                    <?php if($users->onFirstPage()): ?>
                        <span class="px-3 py-1.5 text-xs rounded-lg border border-border text-content-muted bg-surface-card opacity-50 cursor-not-allowed">Prev</span>
                    <?php else: ?>
                        <a href="<?php echo e($users->previousPageUrl()); ?>"
                           class="px-3 py-1.5 text-xs rounded-lg border border-border text-content bg-surface-card hover:bg-surface-alt transition-colors">Prev</a>
                    <?php endif; ?>

                    
                    <?php
                        $current = $users->currentPage();
                        $last    = $users->lastPage();
                        $window  = 2;
                        $start   = max(1, $current - $window);
                        $end     = min($last, $current + $window);
                    ?>

                    <?php if($start > 1): ?>
                        <a href="<?php echo e($users->url(1)); ?>" class="px-3 py-1.5 text-xs rounded-lg border border-border text-content bg-surface-card hover:bg-surface-alt transition-colors">1</a>
                        <?php if($start > 2): ?>
                            <span class="px-2 text-xs text-content-muted">…</span>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php for($i = $start; $i <= $end; $i++): ?>
                        <?php if($i == $current): ?>
                            <span class="px-3 py-1.5 text-xs rounded-lg border border-primary bg-primary text-primary-foreground font-medium"><?php echo e($i); ?></span>
                        <?php else: ?>
                            <a href="<?php echo e($users->url($i)); ?>"
                               class="px-3 py-1.5 text-xs rounded-lg border border-border text-content bg-surface-card hover:bg-surface-alt transition-colors"><?php echo e($i); ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if($end < $last): ?>
                        <?php if($end < $last - 1): ?>
                            <span class="px-2 text-xs text-content-muted">…</span>
                        <?php endif; ?>
                        <a href="<?php echo e($users->url($last)); ?>" class="px-3 py-1.5 text-xs rounded-lg border border-border text-content bg-surface-card hover:bg-surface-alt transition-colors"><?php echo e($last); ?></a>
                    <?php endif; ?>

                    
                    <?php if($users->hasMorePages()): ?>
                        <a href="<?php echo e($users->nextPageUrl()); ?>"
                           class="px-3 py-1.5 text-xs rounded-lg border border-border text-content bg-surface-card hover:bg-surface-alt transition-colors">Next</a>
                    <?php else: ?>
                        <span class="px-3 py-1.5 text-xs rounded-lg border border-border text-content-muted bg-surface-card opacity-50 cursor-not-allowed">Next</span>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </div>
    </div>

    
    <form id="bulk-delete-form" method="POST" action="<?php echo e(route('users.bulkaction')); ?>" class="hidden"
          @submit="if(!confirm('Delete ' + selected.length + ' user(s)? This cannot be undone.')) $event.preventDefault();">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="bulk_action" value="delete">
        <template x-for="id in selected" :key="'del-'+id">
            <input type="hidden" name="ids[]" :value="id">
        </template>
    </form>
    <form id="bulk-clear-form" method="POST" action="<?php echo e(route('users.bulkaction')); ?>" class="hidden"
          @submit="if(!confirm('Clear balances for ' + selected.length + ' user(s)?')) $event.preventDefault();">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="bulk_action" value="clear">
        <template x-for="id in selected" :key="'clr-'+id">
            <input type="hidden" name="ids[]" :value="id">
        </template>
    </form>

    
    <div x-show="showAddUser" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="showAddUser" x-transition.opacity class="absolute inset-0 bg-surface-overlay/60" @click="showAddUser = false"></div>
        <div x-show="showAddUser" x-transition class="relative w-full max-w-lg bg-surface-card rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <h3 class="text-lg font-semibold text-content">Add User</h3>
                <button @click="showAddUser = false" class="text-content-muted hover:text-content transition-colors">&times;</button>
            </div>
            <div class="px-6 py-5">
                <form method="POST" action="<?php echo e(route('createuser')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.form-group','data' => ['label' => 'Username','class' => 'mb-4','required' => true]]); ?>
<?php $component->withName('admin.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Username','class' => 'mb-4','required' => true]); ?>
                        <input type="text" name="username"
                            class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.form-group','data' => ['label' => 'Fullname','class' => 'mb-4','required' => true]]); ?>
<?php $component->withName('admin.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Fullname','class' => 'mb-4','required' => true]); ?>
                        <input type="text" name="name"
                            class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.form-group','data' => ['label' => 'Email','class' => 'mb-4','required' => true]]); ?>
<?php $component->withName('admin.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Email','class' => 'mb-4','required' => true]); ?>
                        <input type="email" name="email"
                            class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.form-group','data' => ['label' => 'Password','class' => 'mb-4','required' => true]]); ?>
<?php $component->withName('admin.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Password','class' => 'mb-4','required' => true]); ?>
                        <input type="text" name="password"
                            class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    <button type="submit" class="inline-flex items-center gap-1.5 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                        Add User
                    </button>
                </form>
            </div>
        </div>
    </div>

    
    <div x-show="showTrading" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="showTrading" x-transition.opacity class="absolute inset-0 bg-surface-overlay/60" @click="showTrading = false"></div>
        <div x-show="showTrading" x-transition class="relative w-full max-w-lg bg-surface-card rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <h3 class="text-lg font-semibold text-content">Add ROI to Selected Users</h3>
                <button @click="showTrading = false" class="text-content-muted hover:text-content transition-colors">&times;</button>
            </div>
            <div class="px-6 py-5">
                <form method="POST" action="<?php echo e(route('users.bulkaction')); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="bulk_action" value="addroi">
                    <template x-for="id in selected" :key="'roi-'+id">
                        <input type="hidden" name="ids[]" :value="id">
                    </template>
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.form-group','data' => ['label' => 'Select Investment Plan','class' => 'mb-4','required' => true]]); ?>
<?php $component->withName('admin.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Select Investment Plan','class' => 'mb-4','required' => true]); ?>
                        <select name="plan"
                            class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                            <option value="" selected disabled>Select Plan</option>
                            <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($plan->id); ?>"><?php echo e($plan->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.form-group','data' => ['label' => 'Date','class' => 'mb-4','required' => true]]); ?>
<?php $component->withName('admin.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Date','class' => 'mb-4','required' => true]); ?>
                        <input type="date" name="datecreated"
                            class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    <p class="text-xs text-content-muted mb-4">
                        ROI is calculated based on each user's invested amount and the selected plan's increment %.
                        <strong class="text-content-secondary">Plan must use % as topup-type.</strong>
                    </p>
                    <button type="submit" class="inline-flex items-center gap-1.5 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                        Add History
                    </button>
                </form>
            </div>
        </div>
    </div>

    
    <div x-show="showTopup" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="showTopup" x-transition.opacity class="absolute inset-0 bg-surface-overlay/60" @click="showTopup = false"></div>
        <div x-show="showTopup" x-transition class="relative w-full max-w-lg bg-surface-card rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <h3 class="text-lg font-semibold text-content">Credit/Debit Accounts</h3>
                <button @click="showTopup = false" class="text-content-muted hover:text-content transition-colors">&times;</button>
            </div>
            <div class="px-6 py-5">
                <form method="POST" action="<?php echo e(route('users.bulkaction')); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="bulk_action" value="topup">
                    <template x-for="id in selected" :key="'topup-'+id">
                        <input type="hidden" name="ids[]" :value="id">
                    </template>
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.form-group','data' => ['label' => 'Amount','class' => 'mb-4','required' => true]]); ?>
<?php $component->withName('admin.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Amount','class' => 'mb-4','required' => true]); ?>
                        <input type="number" step="any" name="topamount" placeholder="Enter amount"
                            class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.form-group','data' => ['label' => 'Select where to Credit/Debit','class' => 'mb-4','required' => true]]); ?>
<?php $component->withName('admin.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Select where to Credit/Debit','class' => 'mb-4','required' => true]); ?>
                        <select name="topcolumn"
                            class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                            <option value="Bonus">Bonus</option>
                            <option value="balance">Account Balance</option>
                        </select>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.form-group','data' => ['label' => 'Credit to add, Debit to subtract','class' => 'mb-4','required' => true]]); ?>
<?php $component->withName('admin.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Credit to add, Debit to subtract','class' => 'mb-4','required' => true]); ?>
                        <select name="toptype"
                            class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                            <option value="">Select type</option>
                            <option value="Credit">Credit</option>
                            <option value="Debit">Debit</option>
                        </select>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    <button type="submit" class="inline-flex items-center gap-1.5 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                        Save
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin-dash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/bitonomy/public_html/resources/views/admin/Users/users.blade.php ENDPATH**/ ?>