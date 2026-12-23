<header dir="rtl"
    class="relative isolate z-50 w-full border-b border-[#e0d1df]/70 bg-[#fdf7f2] text-sm text-[#6a4036] shadow-[0_10px_40px_rgba(106,64,54,0.08)] dark:border-[#3a231d] dark:bg-[#1f1411] dark:text-[#f0e8e0]">
    <div
        class="pointer-events-none absolute inset-x-0 top-0 h-32 bg-gradient-to-l from-[#e0d1df] via-[#e2cd9d] to-[#e1c8be] opacity-60 blur-3xl dark:from-[#3a231d] dark:via-[#4b2b23] dark:to-[#6a4036]">
    </div>

    <nav aria-label="الانتقال العام"
        class="relative mx-auto flex max-w-[95rem] flex-wrap items-center gap-5 px-4 py-4 md:px-8 lg:px-12">




        <!-- Mobile toggle -->
        <div class="flex items-center gap-2 md:hidden">

            <button type="button"
                class="hs-collapse-toggle flex h-11 w-11 items-center justify-center rounded-2xl border border-[#e0d1df] bg-white text-[#6a4036] shadow dark:border-[#3a231d] dark:bg-[#2b1914] dark:text-[#f0e8e0]"
                data-hs-collapse="#navbar-floating-panel" aria-controls="navbar-floating-panel"
                aria-label="إظهار وإخفاء القائمة">
                <svg class="hs-collapse-open:hidden h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg class="hs-collapse-open:block hidden h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M6 6 18 18M6 18 18 6" />
                </svg>
            </button>
        </div>

        <!-- Links + Actions -->
        <div id="navbar-floating-panel"
            class="hs-collapse basis-full grow overflow-hidden transition-all duration-300 md:block md:overflow-visible">
            <div
                class="mt-6 flex flex-col gap-6 rounded-[2.25rem] bg-white/80 p-6 backdrop-blur-md md:mt-0 md:flex-row md:items-center md:justify-between md:bg-transparent md:p-0 dark:bg-[#2b1914]/80">
                <div class="min-w-[10rem] gap-y-3">
                    <a wire:navigate href="/"
                        class="text-2xl font-bold text-[#6a4036] hover:text-[#a8664e] dark:text-[#f0e8e0]"
                        aria-label="كيان">
                        كيان
                    </a>
                    <p class="text-xs text-[#6a4036]/70 dark:text-[#f0e8e0]/70">أناقة عربية، منتجات مختارة بعناية</p>
                </div>

                <!-- Primary links -->
                <div
                    class="flex flex-col divide-y divide-[#e1c8be] text-base font-semibold md:flex-row md:items-center md:divide-y-0 md:gap-6 dark:divide-[#3a231d]">
                    <a wire:navigate href="/"
                        class="py-2 <?php echo e(request()->is('/') ? 'text-[#9c401b]' : 'text-[#6a4036]'); ?> transition hover:text-[#a8664e] dark:text-[#f0e8e0]">
                        الرئيسية
                    </a>
                    <a wire:navigate href="/categories"
                        class="py-2 <?php echo e(request()->is('categories') ? 'text-[#9c401b]' : 'text-[#6a4036]'); ?> transition hover:text-[#a8664e] dark:text-[#f0e8e0]">
                        الفئات
                    </a>
                    <a wire:navigate href="/products"
                        class="py-2 <?php echo e(request()->is('products') ? 'text-[#9c401b]' : 'text-[#6a4036]'); ?> transition hover:text-[#a8664e] dark:text-[#f0e8e0]">
                        المنتجات
                    </a>
                    <a wire:navigate href="/cart"
                        class="flex items-center gap-2 py-2 <?php echo e(request()->is('cart') ? 'text-[#9c401b]' : 'text-[#6a4036]'); ?> transition hover:text-[#a8664e] dark:text-[#f0e8e0]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                        <span>سلة التسوق</span>
                        <span
                            class="rounded-full bg-gradient-to-l from-[#a97a75] to-[#a8664e] px-3 py-0.5 text-xs text-white shadow"><?php echo e($total_count); ?></span>
                    </a>
                </div>

                <!-- Auth / Guest -->
                <div class="flex flex-col gap-4 md:flex-row md:items-center">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->guest()): ?>
                    <a wire:navigate href="/login"
                        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#9c401b] px-6 py-3 text-sm font-semibold text-white shadow-[0_12px_30px_rgba(156,64,27,0.35)] transition hover:-translate-y-0.5">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        تسجيل الدخول
                    </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <div class="hs-dropdown relative [--strategy:static]  [--trigger:click] ">
                        <button type="button" id="navbar-user-menu"
                            class="flex items-center gap-2 rounded-2xl bg-white/80 px-4 py-3 text-[#6a4036] transition hover:text-[#a8664e] dark:bg-[#2b1914] dark:text-[#f0e8e0]">
                            <?php echo e(auth()->user()->name); ?>

                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div class=" md:absolute  hs-dropdown-menu  hidden hs-dropdown-open:opacity-100 hs-dropdown-open:translate-y-0 z-20 mt-2  min-w-[12rem]
                        rounded-2xl border border-[#e0d1df] bg-white/95 p-2 opacity-0 shadow-xl backdrop-blur transition-[opacity,transform] duration-200 dark:border-[#3a231d] dark:bg-[#2b1914]"
                            aria-labelledby="navbar-user-menu">
                            <a wire:navigate href="/my-orders"
                                class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm text-[#6a4036] transition hover:bg-[#f6ebe3] dark:text-[#f0e8e0] dark:hover:bg-[#3a231d]">
                                طلباتي
                            </a>
                            <a wire:navigate href="#"
                                class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm text-[#6a4036] transition hover:bg-[#f6ebe3] dark:text-[#f0e8e0] dark:hover:bg-[#3a231d]">
                                حسابي
                            </a>
                            <a wire:navigate href="/logout"
                                class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm text-[#9c401b] transition hover:bg-[#fdeee7] dark:hover:bg-[#3a231d]">
                                تسجيل الخروج
                            </a>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header><?php /**PATH C:\laragon\www\e-Commerce-arabic-backup\resources\views/livewire/partials/navbar.blade.php ENDPATH**/ ?>