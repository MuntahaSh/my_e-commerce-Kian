<div dir="rtl" class="w-full bg-[#fdf7f2] text-[#6a4036]">

    <section class="w-full max-w-[85rem] py-14 px-4 sm:px-6 lg:px-8 mx-auto">

        <h1 class="text-4xl font-bold mb-10">سلة المشتريات</h1>

        <div class="grid gap-10 lg:grid-cols-3">

            
            <div class="order-1 space-y-8 lg:order-1 lg:col-span-2">

                
                <div class="hidden bg-white rounded-3xl border border-[#f1e3d7] shadow-sm p-8 md:block">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">

                            <thead class="border-b border-[#f1e3d7]">
                                <tr class="text-lg">
                                    <th class="pb-4">المنتج</th>
                                    <th class="pb-4">السعر</th>
                                    <th class="pb-4">الكمية</th>
                                    <th class="pb-4">المجموع</th>
                                    <th class="pb-4"></th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $cart_items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                                <tr wire:key="desktop-<?php echo e($item['product_id']); ?>" x-data x-transition
                                    x-transition.duration.300ms class="border-b border-[#f6ebe1] last:border-none">
                                    
                                    <td class="py-6">
                                        <div class="flex items-center gap-4">
                                            <img class="h-20 w-20 rounded-xl object-cover border border-[#f1e3d7]"
                                                src="<?php echo e(url('storage/'.$item['image'])); ?>">

                                            <span class="font-semibold text-lg">
                                                <?php echo e($item['name']); ?>

                                            </span>
                                        </div>
                                    </td>

                                    
                                    <td class="py-6 font-semibold">
                                        <?php echo e(Number::currency($item['unit_amount'],"ILS")); ?>

                                    </td>

                                    
                                    <td class="py-6">
                                        <div
                                            class="flex items-center border border-[#e7d6c8] rounded-xl overflow-hidden w-fit">

                                            <button wire:click="decreaseQuantity(<?php echo e($item['product_id']); ?>)"
                                                class="px-4 py-2 bg-[#f6ebe1] hover:bg-[#e7d6c8] transition duration-200 active:scale-90">
                                                - </button>

                                            <span x-data="{ qty: <?php echo e($item['quantity']); ?> }"
                                                x-effect="qty = <?php echo e($item['quantity']); ?>" x-transition
                                                class="px-6 py-2 transition-all duration-200">
                                                <?php echo e($item['quantity']); ?>

                                            </span>

                                            <button wire:click="increaseQuantity(<?php echo e($item['product_id']); ?>)"
                                                class="px-4 py-2 bg-[#f6ebe1] hover:bg-[#e7d6c8] transition duration-200 active:scale-90">
                                                + </button>

                                        </div>
                                    </td>

                                    
                                    <td class="py-6 font-bold text-[#9c401b]">
                                        <?php echo e(Number::currency($item["total_amount"],"ILS")); ?>

                                    </td>

                                    
                                    <td class="py-6">
                                        <button wire:click="removeItem(<?php echo e($item['product_id']); ?>)"
                                            x-on:click="$el.closest('tr').classList.add('opacity-0','scale-95')"
                                            class="px-4 py-2 rounded-xl border border-[#e7d6c8]
                   hover:bg-red-500 hover:text-white
                   hover:border-red-600 transition duration-300">
                                            حذف
                                        </button>
                                    </td>

                                </tr>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                                <tr>
                                    <td colspan="5" class="text-center py-16 text-2xl font-semibold text-[#9c401b]">
                                        السلة فارغة حالياً 🛍️
                                    </td>
                                </tr>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </tbody>

                        </table>
                    </div>
                </div>

                
                <div class="md:hidden">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cart_items): ?>
                    <div class="bg-white rounded-3xl border border-[#f1e3d7] shadow-sm p-6">
                        <div class="space-y-6">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $cart_items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div wire:key="mobile-<?php echo e($item['product_id']); ?>" class="space-y-4 pb-6 border-b last:border-0 border-[#f6ebe1]">
                                <div class="flex items-center gap-4">
                                    <img class="h-24 w-24 rounded-2xl object-cover border border-[#f1e3d7]"
                                        src="<?php echo e(url('storage/'.$item['image'])); ?>">
                                    <div class="flex-1 space-y-1">
                                        <p class="text-lg font-semibold"><?php echo e($item['name']); ?></p>
                                        <p class="text-[#a97a75]">
                                            <?php echo e(Number::currency($item['unit_amount'],"ILS")); ?>

                                        </p>
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-4 text-sm">
                                    <div class="flex items-center border border-[#e7d6c8] rounded-xl overflow-hidden">
                                        <button wire:click="decreaseQuantity(<?php echo e($item['product_id']); ?>)"
                                            class="px-4 py-2 bg-[#f6ebe1] hover:bg-[#e7d6c8] transition duration-200 active:scale-95">
                                            -
                                        </button>
                                        <span x-data="{ qty: <?php echo e($item['quantity']); ?> }"
                                            x-effect="qty = <?php echo e($item['quantity']); ?>" x-transition
                                            class="px-6 py-2 text-base font-semibold">
                                            <?php echo e($item['quantity']); ?>

                                        </span>
                                        <button wire:click="increaseQuantity(<?php echo e($item['product_id']); ?>)"
                                            class="px-4 py-2 bg-[#f6ebe1] hover:bg-[#e7d6c8] transition duration-200 active:scale-95">
                                            +
                                        </button>
                                    </div>
                                    <div class="text-lg font-bold text-[#9c401b]">
                                        <?php echo e(Number::currency($item['total_amount'],"ILS")); ?>

                                    </div>
                                    <button wire:click="removeItem(<?php echo e($item['product_id']); ?>)"
                                        class="rounded-xl border border-[#e7d6c8] px-4 py-2 text-[#6a4036] transition hover:bg-red-500 hover:text-white">
                                        حذف
                                    </button>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="bg-white rounded-3xl border border-[#f1e3d7] shadow-sm p-8 text-center text-xl font-semibold text-[#9c401b]">
                        السلة فارغة حالياً 🛍️
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <a href="/products" class="inline-block text-[#9c401b] font-semibold hover:underline">
                    ← متابعة التسوق
                </a>

            </div>

            
            <div class="order-2 lg:order-2 lg:col-span-1">

                <div class="bg-white rounded-3xl border border-[#f1e3d7] shadow-sm p-8 lg:sticky lg:top-28">

                    <h2 class="text-2xl font-bold mb-6">ملخص الطلب</h2>

                    <div class="space-y-3 text-lg">

                        <div class="flex justify-between">
                            <span>المجموع الفرعي</span>
                            <span><?php echo e(Number::currency($grand_total,"ILS")); ?></span>
                        </div>

                        <div class="flex justify-between">
                            <span>الضرائب</span>
                            <span><?php echo e(Number::currency(0,"ILS")); ?></span>
                        </div>

                        <div class="flex justify-between">
                            <span>الشحن</span>
                            <span><?php echo e(Number::currency(0,"ILS")); ?></span>
                        </div>

                        <hr class="my-4 border-[#f1e3d7]">

                        <div class="flex justify-between text-xl font-bold text-[#9c401b]">
                            <span>الإجمالي</span>
                            <span><?php echo e(Number::currency($grand_total,"ILS")); ?></span>
                        </div>

                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cart_items): ?>

                    <a href="/checkout" class="block text-center mt-8 bg-[#9c401b] text-white
                    py-3 rounded-2xl font-semibold
                    hover:bg-[#7d2f12] transition">
                        إتمام الشراء
                    </a>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>

            </div>

        </div>

    </section>


</div>
<?php /**PATH C:\laragon\www\e-Commerce-arabic-backup\resources\views/livewire/cart-page.blade.php ENDPATH**/ ?>