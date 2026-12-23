<div dir="rtl" class="text-right bg-[#fdf7f2] text-[#6a4036]">

    

    <section
        class="relative isolate w-full overflow-hidden rounded-b-[4rem] bg-gradient-to-l from-[#fdf7f2] via-[#f6ebe1] to-[#f1e3d7] px-4 py-12 sm:px-6 md:py-16 lg:px-10 lg:py-20">
        <div
            class="pointer-events-none absolute inset-y-0 start-0 hidden w-1/2 bg-gradient-to-b from-[#e1c8be] via-transparent to-transparent opacity-60 blur-3xl md:block">
        </div>
        <div class="pointer-events-none absolute -top-32 end-10 h-72 w-72 rounded-full bg-[#a97a75]/30 blur-[160px]">
        </div>




        <div>
            <div class="relative flex w-full  items-center justify-center">
                <div
                    class="absolute  bg-gradient-to-br from-[#e0d1df] via-[#e2cd9d] to-[#cd9889] opacity-60 blur-[180px] lg:block">
                </div>
                <div
                    class="relative w-full overflow-hidden rounded-[3rem] border border-white/40 bg-white/75 p-8 shadow-[0_40px_100px_rgba(168,102,78,0.25)]">
                    <div
                        class="absolute inset-0 rounded-[3rem] border border-white/30   bg-[#fdf7f2]/80 ring-1 ring-white/60">
                    </div>
                    <div class="relative mx-auto grid grid-cols-1 md:grid-cols-2 items-center gap-12" dir="rtl">
                        <div class="space-y-6 text-right">

                            <h1
                                class="text-3xl font-bold leading-snug text-[#6a4036] sm:text-4xl md:text-5xl lg:text-6xl">
                                تألقي مع تشكيلة <span class="text-[#9c401b]">متجر كيان</span> الجديدة للعطور، المجوهرات،
                                والأزياء
                                المختارة
                            </h1>
                            <p class="text-lg text-[#6a4036]/80">
                              نوصل لك القطع المختارة خلال 48 ساعة  مع ضمان
                                تبديل
                                مرن. استمتعي بتجربة تسوق عربية مفعمة بالتفاصيل الذهبية.
                            </p>
                            <div class="flex flex-wrap gap-3 text-xs font-semibold text-[#6a4036]/80">
                                <span class="rounded-full bg-white/80 px-4 py-2 shadow">شحن مجاني للطلبات فوق 500
                                    ش</span>
                                <span class="rounded-full bg-white/70 px-4 py-2 shadow">تغليف هدايا </span>
                                <span class="rounded-full bg-white/70 px-4 py-2 shadow">دعم شخصي على مدار الساعة</span>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <a wire:navigate href="/register"
                                    class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#9c401b] px-7 py-3 text-sm font-semibold text-white shadow-[0_15px_35px_rgba(156,64,27,0.35)] transition hover:-translate-y-0.5">
                                    ابدئي التسوق الآن
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path d="M5 12h14M13 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <a wire:navigate href="/categories"
                                    class="inline-flex items-center justify-center gap-2 rounded-2xl border border-[#a8664e]/50 bg-white/80 px-7 py-3 text-sm font-semibold text-[#6a4036] shadow hover:bg-white">
                                    استكشفي الفئات
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </a>
                            </div>

                        </div>
                        <div
                            class="relative w-full max-w-5xl mx-auto overflow-hidden rounded-[2.5rem] h-96 md:h-[28rem] lg:h-[36rem] flex items-center justify-center">
                            <div class="absolute inset-0 bg-cover bg-center"
                                style="background-image: url('<?php echo e(asset('images/home.png')); ?>');"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    



    
    <section class="py-20 bg-white">
        <div class="max-w-xl mx-auto text-center">
            <h2 class="text-5xl font-bold text-[#6a4036]">
                أشهر <span class="text-[#9c401b]">العلامات</span>
            </h2>
            <p class="mb-12 mt-4 text-base text-[#a97a75]">
                تصفحي أفضل العلامات التي تثق بها السيدات في غزة واكتشفي منتجاتهن الحصرية.
            </p>
        </div>

        <div class="max-w-6xl px-4 py-4 mx-auto">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="rounded-3xl border border-[#f0dfd5] bg-[#fffdfb] shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
                    wire:key="brand-<?php echo e($brand->id); ?>">
                    <a wire:navigate href="/products?selected_brands[0]=<?php echo e($brand->id); ?>"
                        class="block overflow-hidden rounded-t-3xl">
                        <img src="<?php echo e(url('storage/'.$brand->image)); ?>" alt="<?php echo e($brand->name); ?>"
                            class="h-64 w-full object-cover">
                    </a>
                    <div class="p-5 text-center">
                        <h3 class="text-2xl font-bold text-[#6a4036]"><?php echo e($brand->name); ?></h3>
                        <p class="text-sm text-[#a97a75] mt-2">منتجات مختارة من <?php echo e($brand->name); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>
    



    
    <section class="bg-[#fdf1e4] py-20">
        <div class="max-w-xl mx-auto text-center">
            <h2 class="text-5xl font-bold text-[#6a4036]">
                تصفحي <span class="text-[#9c401b]">الفئات</span>
            </h2>
            <p class="mb-12 mt-4 text-base text-[#6a4036]/80">
                اختاري الفئة التي تلهمك وابدئي رحلتك مع الخيارات الأكثر طلباً في غزة.
            </p>
        </div>

        <div class="max-w-[95rem] px-4 sm:px-6 lg:px-8 mx-auto">
            <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a wire:navigate href="/products?selected_categories[0]=<?php echo e($category->id); ?>"
                    class="group flex flex-col rounded-3xl border border-white/70 bg-white/80 p-5 shadow-sm backdrop-blur transition hover:-translate-y-1 hover:shadow-lg"
                    wire:key="category-<?php echo e($category->id); ?>">
                    <div class="flex items-center gap-3">
                        <img class="h-12 w-12 rounded-2xl border border-[#f2dad0] object-cover"
                            src="<?php echo e(url('storage/'.$category->image)); ?>" alt="<?php echo e($category->name); ?>">
                        <span class="font-semibold text-[#6a4036] group-hover:text-[#9c401b]"><?php echo e($category->name); ?></span>
                    </div>
                    <p class="mt-3 text-sm text-[#a97a75]">تشكيلة حصرية من <?php echo e($category->name); ?> بلمسة عربية.</p>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>
    



    
    <section class="py-16 bg-white">
        <div class="max-w-xl mx-auto text-center">
            <h2 class="text-5xl font-bold text-[#6a4036]">
                آراء <span class="text-[#9c401b]">عميلاتنا</span>
            </h2>
            <p class="mb-12 mt-4 text-base text-[#a97a75]">
                نحب سماع قصصكن مع متجر كيان. هذه بعض الكلمات من المجتمع الغزي الرائع.
            </p>
        </div>

        <div class="max-w-6xl px-4 mx-auto grid grid-cols-1 gap-6 lg:grid-cols-2">
            
            <div class="rounded-[2.5rem] border border-[#f0dfd5] bg-[#fffaf7] p-6 shadow" dir="rtl">
                <div class="flex flex-wrap items-center justify-between pb-4 mb-6 border-b border-[#f0dfd5]">
                    <div class="flex items-center gap-3">
                        <img src="https://i.postimg.cc/rF6G0Dh9/pexels-emmy-e-2381069.jpg" alt="Ø§Ø¯Ø±ÙŠÙ†"
                            class="h-12 w-12 rounded-full object-cover">
                        <div>
                            <p class="text-base font-semibold text-[#6a4036]">أدرين روي</p>
                            <p class="text-xs text-[#a97a75]">مصممة واجهات - غزة</p>
                        </div>
                    </div>
                    <p class="text-sm text-[#a97a75]">انضمت منذ 2022</p>
                </div>
                <p class="mb-6 text-sm text-[#6a4036]">
                    "تجربة رائعة، جودة العطور والأزياء فاخرة وخدمة التغليف أشعرتني بأن كل طلبية هدية خاصة."
                </p>
                <div
                    class="flex flex-wrap items-center justify-between pt-4 border-t border-[#f0dfd5] text-xs text-[#a97a75]">
                    <div class="flex items-center gap-2">
                        <span class="rounded-full bg-[#f6ebe3] px-3 py-1 text-[#6a4036]">تقييم 4.9</span>
                        <span>12 إعجاب</span>
                    </div>
                    <a wire:navigate href="/contact"
                        class="inline-flex items-center gap-1 font-semibold text-[#9c401b]">
                        تواصلي مع الفريق
                        <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="rounded-[2.5rem] border border-[#f0dfd5] bg-[#fffaf7] p-6 shadow" dir="rtl">
                <div class="flex flex-wrap items-center justify-between pb-4 mb-6 border-b border-[#f0dfd5]">
                    <div class="flex items-center gap-3">
                        <img src="https://i.postimg.cc/q7pv50zT/pexels-edmond-dant-s-4342352.jpg" alt="Ø³ÙˆÙ†ÙŠØ±Ø§"
                            class="h-12 w-12 rounded-full object-cover">
                        <div>
                            <p class="text-base font-semibold text-[#6a4036]">سونيرا روي</p>
                            <p class="text-xs text-[#a97a75]">مديرة مشاريع</p>
                        </div>
                    </div>
                    <p class="text-sm text-[#a97a75]">عميلة منذ 2022</p>
                </div>
                <p class="mb-6 text-sm text-[#6a4036]">
                    "التعامل سلس وخيارات الدفع مناسبة، وصلت القطع بسرعة وبنفس جودة الصور."
                </p>
                <div
                    class="flex flex-wrap items-center justify-between pt-4 border-t border-[#f0dfd5] text-xs text-[#a97a75]">
                    <div class="flex items-center gap-2">
                        <span class="rounded-full bg-[#f6ebe3] px-3 py-1 text-[#6a4036]">تقييم 4.8</span>
                        <span>18 إعجاب</span>
                    </div>
                    <a wire:navigate href="/contact"
                        class="inline-flex items-center gap-1 font-semibold text-[#9c401b]">
                        احكي لنا تجربتك
                        <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
    

</div>
<?php /**PATH C:\laragon\www\e-Commerce-arabic-backup\resources\views/livewire/home-page.blade.php ENDPATH**/ ?>