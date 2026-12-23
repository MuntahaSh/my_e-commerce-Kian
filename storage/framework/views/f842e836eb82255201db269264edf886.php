<footer dir="rtl" class="relative isolate mt-12 bg-[#1f1411] text-[#f0e8e0] shadow-[0_-10px_40px_rgba(0,0,0,0.35)]">
    <div
        class="pointer-events-none absolute inset-0 bg-gradient-to-l from-[#6a4036] via-[#9c401b] to-[#a8664e] opacity-40 blur-[120px]">
    </div>

    <div class="relative mx-auto max-w-[95rem] px-4 py-16 sm:px-6 lg:px-12 lg:py-20">
        <!-- Top grid -->
        <div
            class="grid gap-10 sm:grid-cols-2 lg:grid-cols-[1.1fr_repeat(3,0.8fr)] rounded-[2.5rem] border border-[#3a231d] bg-[#2b1914]/70 p-10 text-sm shadow-2xl shadow-black/30">
            <!-- Brand storytelling -->
            <div class="space-y-4">
                <div class="flex items-center gap-4">
                    <span
                        class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 text-3xl font-black text-[#e2cd9d]">ك</span>
                    <div>
                        <p class="text-lg font-bold text-white"> كيان</p>
                        <p class="text-xs text-[#e0d1df]/70">أناقة عربية وقطع مختارة بعناية يومية</p>
                    </div>
                </div>


            </div>

            <!-- Navigation -->
            <div class="space-y-3">
                <h4 class="text-base font-semibold text-white">تصفح</h4>
                <div class="space-y-2 text-[#e0d1df]">
                    <a wire:navigate href="/"
                        class="flex items-center gap-2 rounded-2xl px-3 py-2 hover:bg-white/5 hover:text-[#e2cd9d] transition">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#e2cd9d]"></span>
                        الرئيسية
                    </a>
                    <a wire:navigate href="/categories"
                        class="flex items-center gap-2 rounded-2xl px-3 py-2 hover:bg-white/5 hover:text-[#e2cd9d] transition">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#e2cd9d]"></span>
                        الفئات
                    </a>
                    <a wire:navigate href="/products"
                        class="flex items-center gap-2 rounded-2xl px-3 py-2 hover:bg-white/5 hover:text-[#e2cd9d] transition">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#e2cd9d]"></span>
                        المنتجات
                    </a>
                    <a wire:navigate href="/cart"
                        class="flex items-center gap-2 rounded-2xl px-3 py-2 hover:bg-white/5 hover:text-[#e2cd9d] transition">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#e2cd9d]"></span>
                        سلة التسوق
                    </a>
                </div>
            </div>

            <!-- Support -->
            <div class="space-y-3">
                <h4 class="text-base font-semibold text-white">الدعم</h4>
                <div class="space-y-2 text-[#e0d1df]">
                    <a wire:navigate href="#"
                        class="block rounded-2xl px-3 py-2 hover:bg-white/5 hover:text-[#e2cd9d] transition">
                        عن كيان
                    </a>
                    <a wire:navigate href="#"
                        class="block rounded-2xl px-3 py-2 hover:bg-white/5 hover:text-[#e2cd9d] transition">
                        الشحن والتوصيل
                    </a>
                    <a wire:navigate href="#"
                        class="block rounded-2xl px-3 py-2 hover:bg-white/5 hover:text-[#e2cd9d] transition">
                        سياسة الاستبدال
                    </a>
                </div>
                <div class="space-y-1 text-xs text-[#e0d1df]/80">
                    <p class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-[#e2cd9d]" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 6.75 12 12l9.75-5.25M4.5 7.5V16.5A2.25 2.25 0 0 0 6.75 18.75h10.5A2.25 2.25 0 0 0 19.5 16.5V7.5" />
                        </svg>
                        @@@@@@@
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-[#e2cd9d]" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 4.5h19.5M2.25 9h19.5M6 13.5h12M9 18h6" />
                        </svg>
                        فلسطين،غزة
                    </p>
                </div>
            </div>

            <!-- Newsletter -->
            <div class="space-y-3">
                <h4 class="text-base font-semibold text-white">النشرة الفاخرة</h4>
                <p class="text-sm text-[#e0d1df]/80">أخبرنا ببريدك لنرسل لك عروضاً حصرية ونصائح تنسيق أسبوعية.</p>
                <form class="space-y-3">
                    <label class="sr-only" for="footer-email">البريد الإلكتروني</label>
                    <div
                        class="flex rounded-3xl border border-[#a8664e]/70 bg-white/10 p-2 focus-within:border-white/60">
                        <input id="footer-email" type="email" name="email"
                            class="w-full rounded-2xl border-none bg-transparent px-3 py-2 text-sm text-white placeholder:text-[#e0d1df]/60 focus:ring-0"
                            placeholder="بريدك الإلكتروني" />
                        <button type="submit"
                            class="rounded-2xl bg-gradient-to-l from-[#a97a75] to-[#9c401b] px-5 py-2 text-xs font-semibold text-white shadow-lg shadow-[#9c401b]/40 transition hover:-translate-y-0.5">
                            انضم الآن
                        </button>
                    </div>
                    <p class="text-xs text-[#e0d1df]/60">بتسجيلك أنت توافق على شروط الاستخدام وسياسة الخصوصية.</p>
                </form>
            </div>
        </div>

        <!-- Bottom bar -->
        <div
            class="mt-10 flex flex-col gap-5 border-t border-[#3a231d] pt-6 text-xs text-[#e0d1df]/70 sm:flex-row sm:items-center sm:justify-between">
            <p>© <?php echo e(now()->format('Y')); ?> كيان. جميع الحقوق محفوظة.</p>
            <div class="flex items-center gap-3">
                <?php
                $socialIcons = [
                'facebook' => 'M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75
                7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157
                1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934
                6.75-7.951z',
                'twitter' => 'M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16
                3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286
                0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64
                6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115A3.23 3.23 0 0 1-.114 9.866a3.283
                3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58c-.268.164-.542.316-.82.455A9.344 9.344 0 0 0 5.026
                15z',
                'instagram' => 'M8 0C5.79 0 5.51.01 4.68.048 3.85.088 3.27.222
                2.76.42c-.53.204-.98.48-1.43.928-.448.45-.724.9-.928 1.43-.198.51-.333 1.09-.372 1.92C.01 5.51 0 5.79 0
                8s.01 2.49.048 3.32c.04.83.174 1.41.372 1.92.204.53.48.98.928 1.43.45.448.9.724 1.43.928.51.198 1.09.333
                1.92.372.83.038 1.11.048 3.32.048s2.49-.01 3.32-.048c.83-.04 1.41-.174 1.92-.372.53-.204.98-.48
                1.43-.928.448-.45.724-.9.928-1.43.198-.51.333-1.09.372-1.92.038-.83.048-1.11.048-3.32s-.01-2.49-.048-3.32c-.04-.83-.174-1.41-.372-1.92-.204-.53-.48-.98-.928-1.43-.45-.448-.9-.724-1.43-.928-.51-.198-1.09-.333-1.92-.372C10.49.01
                10.21 0 8 0Zm0 3.889A4.111 4.111 0 1 1 3.889 8 4.111 4.111 0 0 1 8 3.889Zm5.205-.957a.96.96 0 1
                1-.96-.96.96.96 0 0 1 .96.96Z',
                ];
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $socialIcons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a wire:navigate href="#"
                    class="flex h-10 w-10 items-center justify-center rounded-2xl border border-white/10 text-white transition hover:border-white/40 hover:bg-white/10">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor">
                        <path d="<?php echo e($path); ?>" />
                    </svg>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</footer><?php /**PATH C:\laragon\www\e-Commerce-arabic-backup\resources\views/livewire/partials/footer.blade.php ENDPATH**/ ?>