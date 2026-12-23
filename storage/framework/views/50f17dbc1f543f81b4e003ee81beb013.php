<div class="w-full max-w-[85rem] py-12 px-4 sm:px-6 lg:px-8 mx-auto">
    <h1 class="text-4xl font-extrabold text-[#6a4036] dark:text-[#f0e8e0] mb-8">
        طلباتي
    </h1>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($orders->count() > 0): ?>

    <div
        class="bg-white/80 dark:bg-[#2b1914] border border-[#e8dcd3] dark:border-[#3a231d] shadow-xl rounded-3xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#e7d6c8] dark:divide-[#4a2d20]">
                <thead class="bg-[#f6ebe1]/70 dark:bg-[#3a231d]/70">
                    <tr>

                        <th class="px-6 py-4 text-right text-xs font-bold text-[#6a4036] dark:text-[#f0e8e0] uppercase tracking-wider w-16">
                              الطلب
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-[#6a4036] dark:text-[#f0e8e0] uppercase tracking-wider w-24">
                            التاريخ
                        </th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-[#6a4036] dark:text-[#f0e8e0] uppercase tracking-wider w-32">
                            حالة الطلب
                        </th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-[#6a4036] dark:text-[#f0e8e0] uppercase tracking-wider w-32">
                            حالة الدفع
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-[#6a4036] dark:text-[#f0e8e0] uppercase tracking-wider w-24">
                            المبلغ
                        </th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-[#6a4036] dark:text-[#f0e8e0] uppercase tracking-wider w-32">
                            الإجراءات
                        </th>

                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e7d6c8]/50 dark:divide-[#4a2d20]/50">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                    // Complete status mapping from migration enums
                    $statusConfig = [
                    'new' => ['text' => 'جديد', 'class' => 'bg-blue-100 text-blue-800 border-blue-200
                    dark:bg-blue-900/60 dark:text-blue-200'],
                    'processing' => ['text' => 'قيد المعالجة', 'class' => 'bg-yellow-100 text-yellow-800
                    border-yellow-200 dark:bg-yellow-900/60 dark:text-yellow-200'],
                    'shipped' => ['text' => 'تم الشحن', 'class' => 'bg-purple-100 text-purple-800 border-purple-200
                    dark:bg-purple-900/60 dark:text-purple-200'],
                    'delivered' => ['text' => 'تم استلامه', 'class' => 'bg-green-100 text-green-800 border-green-200
                    dark:bg-green-900/60 dark:text-green-200'],
                    'canceled' => ['text' => 'ملغى', 'class' => 'bg-red-100 text-red-800 border-red-200
                    dark:bg-red-900/60 dark:text-red-200']
                    ];

                    $status = $statusConfig[$order->status] ?? ['text' => 'غير معروف', 'class' => 'bg-gray-100
                    text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200'];

                    $paymentConfig = [
                    'pending' => ['text' => 'قيد الانتظار', 'class' => 'bg-blue-100 text-blue-800 border-blue-200
                    dark:bg-blue-900/60 dark:text-blue-200'],
                    'uploaded' => ['text' => 'إيصال محمل', 'class' => 'bg-orange-100 text-orange-800 border-orange-200
                    dark:bg-orange-900/60 dark:text-orange-200'],
                    'verified' => ['text' => 'تمت المراجعة', 'class' => 'bg-green-100 text-green-800 border-green-200
                    dark:bg-green-900/60 dark:text-green-200']
                    ];

                    $payment = $paymentConfig[$order->payment_status] ?? ['text' => 'غير معروف', 'class' => 'bg-gray-100
                    text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200'];
                    ?>


                    <tr class="hover:bg-[#f8f4f0]/50 dark:hover:bg-[#3a231d]/50 transition-colors">
                        <td class="px-4 py-6 whitespace-nowrap font-bold text-lg text-[#6a4036] dark:text-[#f0e8e0] w-16">
                            <?php echo e($order->id); ?>

                        </td>
                        <td class="px-4 py-6 whitespace-nowrap text-[#6a4036] dark:text-[#e2cd9d] w-24">
                            <?php echo e($order->created_at->format('d M Y')); ?>

                        </td>
                        <td class="px-4 py-6 text-center w-32">
                            <span class="px-3 py-2 rounded-xl border font-semibold text-sm <?php echo e($status['class']); ?>">
                                <?php echo e($status['text']); ?>

                            </span>
                        </td>
                        <td class="px-4 py-6 text-center w-32">
                            <span class="px-3 py-2 rounded-xl border font-semibold text-sm <?php echo e($payment['class']); ?>">
                                <?php echo e($payment['text']); ?>

                            </span>
                        </td>
                        <td class="px-4 py-6 text-right font-bold text-xl text-[#a8664e] w-24">
                            <?php echo e(Number::currency($order->grand_total, 'ils')); ?>

                        </td>
                        <td class="px-4 py-6 text-center w-32">
                            <a href="/my-orders/<?php echo e($order->id); ?>"
                                class="bg-[#a8664e] hover:bg-[#8d4e39] text-white py-2 px-4 rounded-xl font-semibold shadow-md hover:shadow-lg transition-all duration-200 inline-block text-sm">
                                عرض التفاصيل
                            </a>
                        </td>
                    </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="flex justify-center mt-12">
        <?php echo e($orders->links()); ?>

    </div>

    <?php else: ?>
    <!-- Empty State -->
    <div
        class="text-center py-24 border-2 border-dashed border-[#e7d6c8] dark:border-[#4a2d20] rounded-3xl bg-[#f8f4f0]/50 dark:bg-[#3a231d]/30">
        <div
            class="w-28 h-28 bg-[#f6ebe1]/70 mx-auto mb-8 rounded-3xl flex items-center justify-center border-4 border-[#e7d6c8] shadow-lg">
            <svg class="w-14 h-14 text-[#9c401b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
        </div>
        <h2 class="text-3xl font-bold text-[#6a4036] dark:text-[#f0e8e0] mb-4">
            لا توجد طلبات
        </h2>
        <p class="text-xl text-gray-600 dark:text-gray-300 mb-8 max-w-md mx-auto">
            لم تقم بإجراء أي طلبات بعد. ابدأ التسوق الآن!
        </p>
        <a wire:navigate href="/products"
            class="bg-[#a8664e] hover:bg-[#8d4e39] text-white py-4 px-10 rounded-3xl font-bold shadow-lg hover:shadow-xl transition-all duration-300 inline-block">
            التسوق الآن
        </a>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</div>
<?php /**PATH C:\laragon\www\e-Commerce-arabic-backup\resources\views/livewire/my-orders-page.blade.php ENDPATH**/ ?>