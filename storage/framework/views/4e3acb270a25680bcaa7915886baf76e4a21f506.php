
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

    <?php echo $__env->make('user.partials.ticker-tape', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('user.partials.quick-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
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

    <?php
        $walletCount = $wallets->count();
        $maxWallets = 10;
        $canConnect = $walletCount < $maxWallets;

        $featuredWallets = [
            ['name' => 'MetaMask',        'slug' => 'metamask'],
            ['name' => 'Trust Wallet',    'slug' => 'trust-wallet'],
            ['name' => 'Coinbase Wallet', 'slug' => 'coinbase-wallet'],
            ['name' => 'Phantom',         'slug' => 'phantom'],
            ['name' => 'Exodus',          'slug' => 'exodus'],
            ['name' => 'Ledger',          'slug' => 'ledger'],
        ];

        $moreWallets = [
            ['name' => 'OKX',             'slug' => 'okx'],
            ['name' => 'Binance',         'slug' => 'binance'],
            ['name' => 'Rabby',           'slug' => 'rabby'],
            ['name' => 'Tangem',          'slug' => 'tangem'],
            ['name' => 'Arculus',         'slug' => 'arculus'],
            ['name' => 'Namo',            'slug' => 'namo'],
            ['name' => 'DCent',           'slug' => 'dcent'],
            ['name' => 'Trezor',          'slug' => 'trezor'],
            ['name' => 'Atomic Wallet',   'slug' => 'atomic'],
            ['name' => 'Rainbow',         'slug' => 'rainbow'],
            ['name' => 'Argent',          'slug' => 'argent'],
            ['name' => 'KeepKey',         'slug' => 'keepkey'],
            ['name' => 'Guarda',          'slug' => 'guarda'],
            ['name' => 'Coinomi',         'slug' => 'coinomi'],
            ['name' => 'Electrum',        'slug' => 'electrum'],
            ['name' => 'Mycelium',        'slug' => 'mycelium'],
            ['name' => 'Zerion',          'slug' => 'zerion'],
            ['name' => 'Edge',            'slug' => 'edge'],
            ['name' => '1inch',           'slug' => '1inch'],
            ['name' => 'Bitcoin Wallet',  'slug' => 'bitcoin-wallet'],
        ];

        $walletLogo = function ($slug) {
            foreach (['svg', 'png', 'webp', 'jpg'] as $ext) {
                if (file_exists(base_path("temp/wallet/{$slug}.{$ext}"))) {
                    return asset("temp/wallet/{$slug}.{$ext}");
                }
            }
            return asset('temp/wallet/other.png');
        };

        $connectedNames = $wallets->pluck('wallet_name')->map(fn($n) => strtolower($n))->toArray();
    ?>

    <div x-data="walletConnect()" class="inner-page">

        
        <div class="inner-hdr">
            <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
            <div>
                <div class="inner-title">Wallet Connect</div>
                <p class="text-[.72rem] text-[#444] mt-0.5">Manage your connected cryptocurrency wallets</p>
            </div>
        </div>

        <div class="space-y-[9px]">

            
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
                <div class="flex items-center justify-between p-[15px] border-b border-[#1e1e1e]">
                    <div class="flex items-center gap-3">
                        <div class="w-[38px] h-[38px] rounded-[10px] bg-[#1a1a1a] flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-wallet text-blue2 text-[.9rem]"></i>
                        </div>
                        <div>
                            <p class="text-[.88rem] font-medium text-[#fff]">My Connected Wallets</p>
                            <p class="text-[.72rem] text-[#555]"><?php echo e($walletCount); ?> of <?php echo e($maxWallets); ?> slots used</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-1.5">
                        <?php for($i = 0; $i < $maxWallets; $i++): ?>
                            <div class="w-2 h-2 rounded-full <?php echo e($i < $walletCount ? 'bg-[#4a6cf7]' : 'bg-[#2a2a2a]'); ?>"></div>
                        <?php endfor; ?>
                    </div>
                </div>

                <?php if($walletCount > 0): ?>
                    <?php $__currentLoopData = $wallets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wallet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $slug = \Illuminate\Support\Str::slug($wallet->wallet_name);
                            $logoPath = null;
                            foreach (['svg', 'png', 'webp', 'jpg'] as $ext) {
                                if (file_exists(base_path("temp/wallet/{$slug}.{$ext}"))) {
                                    $logoPath = "temp/wallet/{$slug}.{$ext}";
                                    break;
                                }
                            }
                        ?>
                        <div class="flex items-center justify-between p-[15px] border-b border-[#161616] last:border-b-0">
                            <div class="flex items-center gap-3">
                                <div class="w-[44px] h-[44px] rounded-[12px] bg-[#1a1a1a] flex items-center justify-center overflow-hidden flex-shrink-0">
                                    <img src="<?php echo e($logoPath ? asset($logoPath) : asset('temp/wallet/other.png')); ?>"
                                         alt="<?php echo e($wallet->wallet_name); ?>" class="w-[44px] h-[44px] object-contain">
                                </div>
                                <div>
                                    <p class="text-[.88rem] font-medium text-[#fff]"><?php echo e($wallet->wallet_name); ?></p>
                                    <p class="text-[.72rem] text-[#555]">Connected <?php echo e($wallet->created_at->diffForHumans()); ?></p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-[.68rem] font-medium px-2.5 py-1 rounded-[20px]"
                                  style="background:rgba(0,212,124,.1);color:#00d47c;border:1px solid rgba(0,212,124,.2)">
                                <span class="w-1.5 h-1.5 rounded-full bg-grn"></span>
                                Active
                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <div class="text-center py-12 px-5 text-[#444]">
                        <i class="fa-solid fa-wallet text-[2rem] block mb-[10px] opacity-20"></i>
                        <p class="text-[.84rem] font-medium text-[#fff] mb-1">No Wallets Connected</p>
                        <p class="text-[.78rem]">Connect your first cryptocurrency wallet to start earning daily rewards.</p>
                    </div>
                <?php endif; ?>
            </div>

            
            <?php if($canConnect): ?>
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden"
                 x-data="{ expanded: <?php echo e($walletCount === 0 ? 'true' : 'false'); ?> }">
                <button @click="expanded = !expanded"
                        class="flex items-center justify-between w-full p-[15px] text-left">
                    <div class="flex items-center gap-3">
                        <div class="w-[38px] h-[38px] rounded-[10px] bg-[#1a1a1a] flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-plus text-blue2 text-[.9rem]"></i>
                        </div>
                        <div>
                            <p class="text-[.88rem] font-medium text-[#fff]">Connect New Wallet</p>
                            <p class="text-[.72rem] text-[#555]">Choose a provider and enter your recovery phrase</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-down text-[#444] text-[.75rem] transition-transform"
                       :class="expanded ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="expanded" x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="border-t border-[#161616]">
                    <div class="p-[15px] space-y-[15px]">

                        
                        <div>
                            <p class="text-[.68rem] uppercase tracking-[.07em] text-[#444] mb-[10px]">Popular Wallets</p>
                            <div class="grid grid-cols-3 gap-[9px]">
                                <?php $__currentLoopData = $featuredWallets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $isConnected = in_array(strtolower($fw['name']), $connectedNames); ?>
                                    <button type="button"
                                        @click="selectWallet('<?php echo e($fw['name']); ?>')"
                                        class="relative flex flex-col items-center gap-2 p-[13px_14px] rounded-[11px] border transition-all duration-200 <?php echo e($isConnected ? 'opacity-50 cursor-not-allowed' : ''); ?>"
                                        :style="selectedWallet === '<?php echo e($fw['name']); ?>' ? 'border-color:#4a6cf7;background:rgba(74,108,247,.06)' : 'border-color:#1e1e1e'"
                                        @mouseover="if(selectedWallet !== '<?php echo e($fw['name']); ?>') $el.style.borderColor='#2a2a2a'"
                                        @mouseout="if(selectedWallet !== '<?php echo e($fw['name']); ?>') $el.style.borderColor='#1e1e1e'"
                                        <?php echo e($isConnected ? 'disabled' : ''); ?>>
                                        <img src="<?php echo e($walletLogo($fw['slug'])); ?>" alt="<?php echo e($fw['name']); ?>"
                                             class="w-[34px] h-[34px] rounded-[8px] object-contain">
                                        <span class="text-[.72rem] font-medium text-[#aaa] text-center leading-tight"><?php echo e($fw['name']); ?></span>
                                        <?php if($isConnected): ?>
                                            <i class="fa-solid fa-circle-check text-grn absolute top-1.5 right-1.5" style="font-size:.7rem"></i>
                                        <?php endif; ?>
                                    </button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        
                        <div>
                            <button type="button" @click="showMoreWallets = !showMoreWallets"
                                class="flex items-center gap-2 text-[.75rem] font-medium text-blue2 transition-opacity hover:opacity-75">
                                <span x-text="showMoreWallets ? 'Show Less' : 'More Wallets'"></span>
                                <i class="fa-solid fa-chevron-down text-[.65rem] transition-transform"
                                   :class="showMoreWallets ? 'rotate-180' : ''"></i>
                            </button>

                            <div x-show="showMoreWallets" x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                 class="mt-[10px]">
                                <div class="grid grid-cols-4 gap-[9px]">
                                    <?php $__currentLoopData = $moreWallets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $isConnected = in_array(strtolower($mw['name']), $connectedNames); ?>
                                        <button type="button"
                                            @click="selectWallet('<?php echo e($mw['name']); ?>')"
                                            class="relative flex flex-col items-center gap-1.5 p-[10px_8px] rounded-[11px] border transition-all duration-200 <?php echo e($isConnected ? 'opacity-50 cursor-not-allowed' : ''); ?>"
                                            :style="selectedWallet === '<?php echo e($mw['name']); ?>' ? 'border-color:#4a6cf7;background:rgba(74,108,247,.06)' : 'border-color:#1e1e1e'"
                                            @mouseover="if(selectedWallet !== '<?php echo e($mw['name']); ?>') $el.style.borderColor='#2a2a2a'"
                                            @mouseout="if(selectedWallet !== '<?php echo e($mw['name']); ?>') $el.style.borderColor='#1e1e1e'"
                                            <?php echo e($isConnected ? 'disabled' : ''); ?>>
                                            <img src="<?php echo e($walletLogo($mw['slug'])); ?>" alt="<?php echo e($mw['name']); ?>"
                                                 class="w-[28px] h-[28px] rounded-[6px] object-contain">
                                            <span class="text-[.65rem] text-[#555] text-center truncate w-full"><?php echo e($mw['name']); ?></span>
                                            <?php if($isConnected): ?>
                                                <i class="fa-solid fa-circle-check text-grn absolute top-1 right-1" style="font-size:.65rem"></i>
                                            <?php endif; ?>
                                        </button>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>

                        
                        <form method="POST" action="<?php echo e(route('wallectConnect')); ?>" @submit="handleSubmit($event)">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="wallet" :value="selectedWallet">

                            <div x-show="selectedWallet" x-cloak
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="space-y-[9px]">

                                
                                <div class="flex items-center gap-3 p-[10px_12px] rounded-[10px] bg-[#0d0d0d] border border-[#1e1e1e]">
                                    <i class="fa-solid fa-circle-check text-blue2 text-[.88rem] flex-shrink-0"></i>
                                    <p class="text-[.82rem] text-[#aaa] flex-1">
                                        Selected: <span class="font-semibold text-[#fff]" x-text="selectedWallet"></span>
                                    </p>
                                    <button type="button" @click="selectedWallet = ''"
                                            class="text-[#444] hover:text-[#888] transition-colors">
                                        <i class="fa-solid fa-xmark text-[.8rem]"></i>
                                    </button>
                                </div>

                                
                                <div class="rounded-[9px] p-[10px_12px] flex items-start gap-2.5"
                                     style="background:rgba(245,197,66,.04);border:1px solid rgba(245,197,66,.12)">
                                    <i class="fa-solid fa-triangle-exclamation flex-shrink-0 mt-0.5" style="color:#f5c542;font-size:.82rem"></i>
                                    <p class="text-[.74rem] text-[#777] leading-[1.55]">
                                        <strong class="text-[#f5c542]">Important:</strong>
                                        Your recovery phrase is encrypted and securely stored. We never access your funds directly.
                                    </p>
                                </div>

                                
                                <div>
                                    <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">
                                        <i class="fa-solid fa-key mr-1"></i>Recovery Phrase (Seed Phrase)
                                    </label>
                                    <div class="relative bg-[#0d0d0d] border border-[#1e1e1e] rounded-[14px] p-[15px] transition-colors"
                                         :style="hasError ? 'border-color:#ff4560' : ''">
                                        <textarea
                                            name="mnemonic"
                                            x-model="recoveryPhrase"
                                            @input="validatePhrase()"
                                            class="w-full bg-transparent font-mono text-[.82rem] text-[#fff] placeholder-[#333] focus:outline-none resize-none leading-[1.6]"
                                            rows="3"
                                            placeholder="Enter your 12 or 24 word recovery phrase separated by spaces..."
                                            required></textarea>
                                        <div class="text-right text-[.68rem] mt-1 font-medium"
                                             :class="wordCount >= 12 && wordCount <= 24 ? 'text-grn' : 'text-[#444]'">
                                            <span x-text="wordCount"></span>/12â€“24 words
                                        </div>
                                    </div>

                                    
                                    <div class="flex flex-wrap gap-4 mt-[8px]">
                                        <div class="flex items-center gap-1.5 text-[.72rem]">
                                            <i class="fa-solid fa-circle-check text-[.75rem]"
                                               :class="wordCount >= 12 && wordCount <= 24 ? 'text-grn' : 'text-[#333]'"></i>
                                            <span :class="wordCount >= 12 && wordCount <= 24 ? 'text-grn' : 'text-[#444]'">12â€“24 words</span>
                                        </div>
                                        <div class="flex items-center gap-1.5 text-[.72rem]">
                                            <i class="fa-solid fa-circle-check text-[.75rem]"
                                               :class="recoveryPhrase.length > 0 && !hasInvalidChars ? 'text-grn' : 'text-[#333]'"></i>
                                            <span :class="recoveryPhrase.length > 0 && !hasInvalidChars ? 'text-grn' : 'text-[#444]'">Valid characters</span>
                                        </div>
                                    </div>
                                </div>

                                
                                <button type="submit"
                                    x-show="isValidPhrase"
                                    x-transition
                                    :disabled="isConnecting"
                                    class="w-full flex items-center justify-center gap-2 p-[14px] rounded-[12px] bg-[#4a6cf7] text-[#fff] text-[.95rem] font-medium hover:opacity-[.88] transition-all"
                                    :class="isConnecting ? 'opacity-75 cursor-wait' : ''">
                                    <template x-if="!isConnecting">
                                        <span class="flex items-center gap-2">
                                            <i class="fa-solid fa-link text-[.85rem]"></i>
                                            Connect <span x-text="selectedWallet"></span>
                                        </span>
                                    </template>
                                    <template x-if="isConnecting">
                                        <span class="flex items-center gap-2">
                                            <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                            </svg>
                                            Connecting...
                                        </span>
                                    </template>
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
            <?php else: ?>
            
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-start gap-3">
                    <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center flex-shrink-0"
                         style="background:rgba(74,108,247,.1)">
                        <i class="fa-solid fa-circle-info text-blue2 text-[.9rem]"></i>
                    </div>
                    <div>
                        <p class="text-[.88rem] font-medium text-[#fff]">Maximum Wallets Reached</p>
                        <p class="text-[.74rem] text-[#555] mt-1 leading-[1.55]">
                            You've connected <?php echo e($maxWallets); ?> wallets, the maximum allowed. Contact support if you need to free up a slot.
                        </p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="h-2 bg-[#0a0a0a] border-t border-b border-[#111] -mx-[16px]"></div>

            
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-3 mb-[15px]">
                    <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center flex-shrink-0"
                         style="background:rgba(0,212,124,.1)">
                        <i class="fa-solid fa-money-bill-trend-up text-grn text-[.9rem]"></i>
                    </div>
                    <p class="text-[.88rem] font-medium text-[#fff]">Earning Rewards</p>
                </div>
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[12px] overflow-hidden mb-[10px]">
                    <div class="flex justify-between p-[12px_14px] border-b border-[#161616]">
                        <span class="text-[.81rem] text-[#444]">Daily Reward</span>
                        <span class="text-[.81rem] font-semibold text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($settings->min_return); ?></span>
                    </div>
                    <div class="flex justify-between p-[12px_14px]">
                        <span class="text-[.81rem] text-[#444]">Min Balance Required</span>
                        <span class="text-[.81rem] font-semibold text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($settings->min_balance); ?></span>
                    </div>
                </div>
                <p class="text-[.74rem] text-[#555] leading-[1.55]">
                    Each connected wallet earns daily rewards automatically. Ensure your wallet meets the minimum balance requirement.
                </p>
            </div>

            
            <?php if($walletCount > 0): ?>
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <p class="text-[.88rem] font-medium text-[#fff] mb-[12px]">Connection Summary</p>
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[12px] overflow-hidden mb-[10px]">
                    <div class="flex justify-between p-[12px_14px] border-b border-[#161616]">
                        <span class="text-[.81rem] text-[#444]">Active Wallets</span>
                        <span class="text-[.81rem] font-semibold text-grn"><?php echo e($wallets->where('status', 'active')->count()); ?></span>
                    </div>
                    <div class="flex justify-between p-[12px_14px] border-b border-[#161616]">
                        <span class="text-[.81rem] text-[#444]">Available Slots</span>
                        <span class="text-[.81rem] font-semibold text-[#fff]"><?php echo e($maxWallets - $walletCount); ?></span>
                    </div>
                    <div class="flex justify-between p-[12px_14px]">
                        <span class="text-[.81rem] text-[#444]">Est. Daily Earnings</span>
                        <span class="text-[.81rem] font-semibold text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($settings->min_return * $walletCount); ?></span>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between text-[.68rem] text-[#444] mb-[6px]">
                        <span class="uppercase tracking-[.07em]">Capacity</span>
                        <span><?php echo e($walletCount); ?>/<?php echo e($maxWallets); ?></span>
                    </div>
                    <div class="w-full h-[5px] rounded-full bg-[#1a1a1a] overflow-hidden">
                        <div class="h-full rounded-full bg-[#4a6cf7] transition-all"
                             style="width: <?php echo e(($walletCount / $maxWallets) * 100); ?>%"></div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <p class="text-[.88rem] font-medium text-[#fff] mb-[14px]">Security</p>
                <div class="space-y-[14px]">
                    <div class="flex items-start gap-3">
                        <div class="w-[32px] h-[32px] rounded-[8px] flex items-center justify-center flex-shrink-0"
                             style="background:rgba(0,212,124,.1)">
                            <i class="fa-solid fa-shield-halved text-grn text-[.8rem]"></i>
                        </div>
                        <div>
                            <p class="text-[.82rem] font-medium text-[#fff]">Bank-Level Encryption</p>
                            <p class="text-[.72rem] text-[#444] mt-0.5">256-bit AES encryption at rest</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-[32px] h-[32px] rounded-[8px] flex items-center justify-center flex-shrink-0"
                             style="background:rgba(74,108,247,.1)">
                            <i class="fa-solid fa-eye-slash text-blue2 text-[.8rem]"></i>
                        </div>
                        <div>
                            <p class="text-[.82rem] font-medium text-[#fff]">Privacy First</p>
                            <p class="text-[.72rem] text-[#444] mt-0.5">No direct fund access</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-[32px] h-[32px] rounded-[8px] flex items-center justify-center flex-shrink-0"
                             style="background:rgba(245,197,66,.1)">
                            <i class="fa-solid fa-bolt text-ylw text-[.8rem]"></i>
                        </div>
                        <div>
                            <p class="text-[.82rem] font-medium text-[#fff]">Instant Setup</p>
                            <p class="text-[.72rem] text-[#444] mt-0.5">Connect in under 30 seconds</p>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <p class="text-[.88rem] font-medium text-[#fff] mb-[6px]">Need Help?</p>
                <p class="text-[.74rem] text-[#555] mb-[12px] leading-[1.55]">
                    If you're having trouble connecting or your wallet isn't listed, our support team can assist.
                </p>
                <a href="<?php echo e(route('support')); ?>"
                   class="inline-flex items-center gap-1.5 text-[.78rem] font-medium text-blue2 hover:opacity-75 transition-opacity no-underline">
                    Contact Support
                    <i class="fa-solid fa-arrow-right text-[.7rem]"></i>
                </a>
            </div>

        </div>

        
        <div x-show="isConnecting" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             class="fixed inset-0 z-[700] flex items-center justify-center"
             style="background:rgba(0,0,0,.88);backdrop-filter:blur(6px)">
            <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[22px] p-[32px_24px] max-w-sm w-full mx-4 text-center"
                 style="animation:popIn .35s ease">
                
                <div class="relative w-[72px] h-[72px] mx-auto mb-6">
                    <div class="absolute inset-0 rounded-full animate-ping"
                         style="background:rgba(74,108,247,.2)"></div>
                    <div class="relative w-[72px] h-[72px] rounded-full flex items-center justify-center"
                         style="background:rgba(74,108,247,.12);border:1px solid rgba(74,108,247,.3)">
                        <i class="fa-solid fa-wallet text-blue2 text-[1.6rem]"></i>
                    </div>
                </div>

                <p class="font-sora font-bold text-[1.15rem] text-[#fff] mb-2">Connecting Wallet</p>
                <p class="text-[.82rem] text-[#aaa] mb-6">
                    Verifying <span class="font-semibold text-blue2" x-text="selectedWallet"></span> connection...
                </p>

                
                <div class="space-y-3 text-left mb-6">
                    <div class="flex items-center gap-3" x-data="{ done: false }" x-init="setTimeout(() => done = true, 800)">
                        <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 transition-colors"
                             :style="done ? 'background:rgba(0,212,124,.1)' : 'background:#1a1a1a'">
                            <template x-if="done"><i class="fa-solid fa-check text-grn" style="font-size:.6rem"></i></template>
                            <template x-if="!done">
                                <svg class="animate-spin h-3 w-3 text-[#444]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </template>
                        </div>
                        <span class="text-[.78rem]" :class="done ? 'text-[#fff]' : 'text-[#444]'">Validating recovery phrase</span>
                    </div>
                    <div class="flex items-center gap-3" x-data="{ done: false }" x-init="setTimeout(() => done = true, 2000)">
                        <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 transition-colors"
                             :style="done ? 'background:rgba(0,212,124,.1)' : 'background:#1a1a1a'">
                            <template x-if="done"><i class="fa-solid fa-check text-grn" style="font-size:.6rem"></i></template>
                            <template x-if="!done">
                                <svg class="animate-spin h-3 w-3 text-[#444]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </template>
                        </div>
                        <span class="text-[.78rem]" :class="done ? 'text-[#fff]' : 'text-[#444]'">Establishing secure connection</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-5 h-5 rounded-full bg-[#1a1a1a] flex items-center justify-center flex-shrink-0">
                            <svg class="animate-spin h-3 w-3 text-[#444]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </div>
                        <span class="text-[.78rem] text-[#444]">Registering wallet</span>
                    </div>
                </div>

                <p class="text-[.68rem] text-[#444]">This may take a few moments. Please don't close this page.</p>
            </div>
        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function walletConnect() {
    return {
        selectedWallet: '',
        recoveryPhrase: '',
        isConnecting: false,
        showMoreWallets: false,
        hasError: false,

        connectedWallets: <?php echo json_encode($connectedNames, 15, 512) ?>,

        selectWallet(wallet) {
            if (this.connectedWallets.includes(wallet.toLowerCase())) return;
            this.selectedWallet = wallet;
        },

        get wordCount() {
            if (!this.recoveryPhrase) return 0;
            return this.recoveryPhrase.trim().split(/\s+/).filter(w => w.length > 0).length;
        },

        get hasInvalidChars() {
            if (!this.recoveryPhrase) return false;
            return !/^[a-zA-Z\s]+$/.test(this.recoveryPhrase);
        },

        get isValidPhrase() {
            return this.wordCount >= 12 && this.wordCount <= 24 && !this.hasInvalidChars;
        },

        validatePhrase() {
            this.hasError = false;
            if (this.recoveryPhrase.length > 0) {
                this.hasError = this.hasInvalidChars || (this.wordCount > 0 && this.wordCount < 12);
            }
        },

        handleSubmit(e) {
            if (!this.isValidPhrase || !this.selectedWallet) {
                e.preventDefault();
                return;
            }
            this.isConnecting = true;
            setTimeout(() => { this.isConnecting = false; }, 20000);
        }
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\connect-wallet.blade.php ENDPATH**/ ?>