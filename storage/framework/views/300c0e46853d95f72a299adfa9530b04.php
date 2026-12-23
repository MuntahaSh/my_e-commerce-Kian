<div dir="rtl" class="bg-[#fdf7f2] text-[#6a4036]">

    
    <section class="relative isolate w-full overflow-hidden rounded-b-[3.5rem] px-4 py-14 sm:px-6 md:py-20 lg:px-10">

        
        <div
            class="pointer-events-none absolute inset-0 bg-gradient-to-br from-[#f0dfd5] via-[#fee9dc] to-[#f2d2c5] opacity-70 blur-[140px]">
        </div>

        <div class="relative mx-auto max-w-[90rem] text-center">


            <h1 class="mt-6 text-3xl font-bold leading-snug sm:text-4xl md:text-5xl">
                اكتشفي عالم <span class="text-[#9c401b]">كيان</span> من خلال فئاتنا
            </h1>

            <p class="mt-4 text-base text-[#a97a75] max-w-2xl mx-auto">
                كل فئة تم اختيارها بعناية لتعكس الذوق الرفيع والتفاصيل التي تميز علامتنا.
                اختاري ما يناسبك وابدئي رحلة تسوق مختلفة.
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-3 text-xs font-semibold text-[#6a4036]/80">
                <span class="rounded-full bg-white/85 px-4 py-2 shadow">منتجات مختارة</span>
                <span class="rounded-full bg-white/75 px-4 py-2 shadow">جودة عالية</span>
                <span class="rounded-full bg-white/75 px-4 py-2 shadow">تحديث مستمر</span>
            </div>

        </div>
    </section>


    
    <section class="py-20 px-4 sm:px-6 lg:px-10">
        <div class="mx-auto max-w-[95rem]">

            
            <div class="mb-14 text-center">
                <h2 class="text-4xl md:text-5xl font-bold">
                    اختاري الفئة المناسبة لك
                </h2>
                <p class="mt-4 text-base text-[#a97a75] max-w-2xl mx-auto">
                    من العطور الفاخرة إلى الأزياء الراقية والأكسسوارات اللامعة —
                    كل فئة تحمل لمسة خاصة بكِ.
                </p>
            </div>

            
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a wire:navigate href="/products?selected_categories[0]=<?php echo e($category->id); ?>"
                    wire:key="category-<?php echo e($category->id); ?>" class="group relative flex flex-col justify-between rounded-[2.5rem]
                          border border-white/70 bg-white/90 p-6 shadow-sm backdrop-blur
                          transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                    
                    <div class="flex items-center gap-4">
                        <div
                            class="h-16 w-16 rounded-2xl border border-[#f2dad0] bg-[#fff7f1] p-2 shadow-inner overflow-hidden">
                            <img src="<?php echo e(url('storage/'.$category->image)); ?>" alt="<?php echo e($category->name); ?>"
                                class="h-full w-full rounded-xl object-cover transition duration-300 group-hover:scale-110">
                        </div>

                        <div class="text-right">
                            <h3 class="text-lg font-semibold transition group-hover:text-[#9c401b]">
                                <?php echo e($category->name); ?>

                            </h3>

                            <p class="text-xs text-[#a97a75] mt-1">
                                اكتشفي منتجات <?php echo e($category->name); ?>

                            </p>
                        </div>
                    </div>

                    
                    <div class="mt-6 flex flex-wrap gap-2 text-xs text-[#a97a75]">
                        <span class="rounded-full bg-[#fdf1e4] px-3 py-1">خيارات متنوعة</span>
                        <span class="rounded-full bg-[#f6ebe3] px-3 py-1">تسليم سريع</span>
                    </div>

                    
                    <div class="mt-6 flex items-center justify-between text-sm font-semibold text-[#9c401b]">
                        <span>تصفح المنتجات</span>
                        <svg class="h-4 w-4 transition group-hover:rotate-180" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </div>

                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>
        </div>
    </section>

</div><?php /**PATH C:\laragon\www\e-Commerce-arabic-backup\resources\views/livewire/categories-page.blade.php ENDPATH**/ ?>