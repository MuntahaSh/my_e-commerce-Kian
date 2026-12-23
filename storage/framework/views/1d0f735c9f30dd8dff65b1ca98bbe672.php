<div class="w-full max-w-[85rem] py-12 px-4 sm:px-6 lg:px-8 mx-auto">

    <div class="text-center mb-12">
        <h1 class="text-4xl font-extrabold text-[#6a4036] dark:text-[#f0e8e0] mb-4">
            تفاصيل الطلب <?php echo e($order->id); ?>

        </h1>
        <p class="text-xl text-gray-600 dark:text-gray-300">
            تاريخ الطلب: <?php echo e($order->created_at->format('d-m-Y')); ?>

        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Main Content (Items + Address) -->
        <div class="lg:col-span-2 space-y-8">

            <!-- Order Items Table -->
            <div class="bg-white/80 dark:bg-[#2b1914] border border-[#e8dcd3] dark:border-[#3a231d] shadow-xl rounded-3xl p-8">
                <h2 class="text-2xl font-bold text-[#6a4036] dark:text-[#f0e8e0] mb-6 underline">
                    عناصر الطلب
                </h2>
                <div class="overflow-x-auto lg:overflow-visible">
                    
                    <div class="block lg:hidden space-y-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $order_items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="bg-white/50 dark:bg-[#3a231d]/50 p-6 rounded-2xl border border-[#e7d6c8] shadow-md">
                                <div class="flex items-start gap-4 mb-4">
                                    <img src="<?php echo e(asset('storage/' . $item->product->images[0])); ?>"
                                         alt="<?php echo e($item->product->name); ?>"
                                         class="w-20 h-20 flex-shrink-0 rounded-2xl object-cover border border-[#e8dcd3]">
                                    <div class="flex-1 min-w-0">
                                        <p class="font-bold text-[#6a4036] dark:text-[#f0e8e0] text-lg line-clamp-2">
                                            <?php echo e($item->product->name); ?>

                                        </p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">السعر:</span>
                                        <span class="font-semibold text-[#a8664e]"><?php echo e(Number::currency($item->unite_amount, 'ils')); ?></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">الكمية:</span>
                                        <span class="font-bold text-lg text-[#6a4036]"><?php echo e($item->quantity); ?></span>
                                    </div>
                                    <div class="flex justify-between col-span-2 pt-2 border-t border-[#e7d6c8]/50">
                                        <span class="text-gray-600 dark:text-gray-400 font-semibold">المجموع:</span>
                                        <span class="font-bold text-xl text-[#a8664e]"><?php echo e(Number::currency($item->total_amount, 'ils')); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div class="hidden lg:block">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-[#e7d6c8] dark:border-[#4a2d20]">
                                    <th class="text-right py-4 font-bold text-[#6a4036] dark:text-[#f0e8e0] pr-4 w-[60%]">
                                        المنتج
                                    </th>
                                    <th class="text-right py-4 font-bold text-[#6a4036] dark:text-[#f0e8e0] px-4 w-[12%]">
                                        السعر
                                    </th>
                                    <th class="text-center py-4 font-bold text-[#6a4036] dark:text-[#f0e8e0] px-4 w-[8%]">
                                        الكمية
                                    </th>
                                    <th class="text-right py-4 font-bold text-[#6a4036] dark:text-[#f0e8e0] pl-4 w-[20%]">
                                        المجموع
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#e7d6c8]/50 dark:divide-[#4a2d20]/50">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $order_items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="hover:bg-[#f6ebe1]/50 dark:hover:bg-[#3a231d]/50 transition-colors">
                                        <td class="py-6 pr-4">
                                            <div class="flex items-center gap-4">
                                                <img src="<?php echo e(asset('storage/' . $item->product->images[0])); ?>"
                                                     alt="<?php echo e($item->product->name); ?>"
                                                     class="w-16 h-16 flex-shrink-0 rounded-2xl object-cover border border-[#e8dcd3]">
                                                <div class="min-w-0 flex-1">
                                                    <p class="font-semibold text-[#6a4036] dark:text-[#f0e8e0] line-clamp-2">
                                                        <?php echo e($item->product->name); ?>

                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-6 px-4 font-semibold text-[#a8664e]">
                                            <?php echo e(Number::currency($item->unite_amount, 'ils')); ?>

                                        </td>
                                        <td class="py-6 px-4 text-center font-bold text-lg text-[#6a4036]">
                                            <?php echo e($item->quantity); ?>

                                        </td>
                                        <td class="py-6 pl-4 text-right font-bold text-xl text-[#a8664e]">
                                            <?php echo e(Number::currency($item->total_amount, 'ils')); ?>

                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Address Card (Single) -->
            <div class="bg-white/80 dark:bg-[#2b1914] border border-[#e8dcd3] dark:border-[#3a231d] shadow-xl rounded-3xl p-8">
                <h2 class="text-2xl font-bold text-[#6a4036] dark:text-[#f0e8e0] mb-6 underline">
                    عنوان التسليم
                </h2>
                <div class="bg-[#f8f4f0] dark:bg-[#3a231d] p-8 rounded-2xl border border-[#e7d6c8]">
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="flex-1">
                            <p class="text-lg font-semibold text-[#6a4036] dark:text-[#f0e8e0] mb-2">
                                <?php echo e($address->first_name); ?> <?php echo e($address->last_name); ?>

                            </p>
                            <p class="text-gray-600 dark:text-gray-300">
                                <?php echo e($address->street_address); ?>

                            </p>
                            <p class="text-gray-600 dark:text-gray-300">
                                <?php echo e($address->city); ?>، <?php echo e($address->state); ?> <?php echo e($address->zip_code); ?>

                            </p>
                        </div>
                        <div class="flex-1 text-right md:text-left">
                            <p class="font-semibold text-[#6a4036] dark:text-[#f0e8e0] mb-2">
                                الهاتف:
                            </p>
                            <p class="text-xl font-bold text-[#a8664e]">
                                <?php echo e($address->phone); ?>

                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Sidebar Summary -->
        <div class="space-y-6">
            <!-- Status Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Order Status -->
                <div class="bg-white/80 dark:bg-[#2b1914] border border-[#e8dcd3] dark:border-[#3a231d] shadow-xl rounded-3xl p-6 text-center">
                    <div class="w-16 h-16 bg-green-100 dark:bg-green-900/50 rounded-3xl flex items-center justify-center mx-auto mb-4 border-4 border-green-200">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#6a4036] dark:text-[#f0e8e0] mb-2">
                        حالة الطلب
                    </h3>
                    <?php
                        $statusText = match($order->status) {
                            'new' => 'جديد',
                            'processing' => 'قيد المعالجة',
                            'shipped' => 'تم الشحن',
                            'delivered' => 'مُسلم',
                            'canceled' => 'ملغى',
                            default => 'غير معروف'
                        };
                        $statusClass = match($order->status) {
                            'delivered' => 'bg-green-100 text-green-800 border-green-200',
                            'shipped' => 'bg-blue-100 text-blue-800 border-blue-200',
                            'processing' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                            'new' => 'bg-gray-100 text-gray-800 border-gray-200',
                            'canceled' => 'bg-red-100 text-red-800 border-red-200',
                            default => 'bg-gray-100 text-gray-800 border-gray-200'
                        };
                    ?>
                    <span class="inline-block px-6 py-3 rounded-2xl border font-semibold text-sm <?php echo e($statusClass); ?>">
                        <?php echo e($statusText); ?>

                    </span>
                </div>

                <!-- Payment Status -->
                <div class="bg-white/80 dark:bg-[#2b1914] border border-[#e8dcd3] dark:border-[#3a231d] shadow-xl rounded-3xl p-6 text-center">
                    <div class="w-16 h-16 <?php echo e($order->payment_status == 'paid' || $order->payment_status == 'verified' ? 'bg-green-100 dark:bg-green-900/50' : 'bg-yellow-100 dark:bg-yellow-900/50'); ?> rounded-3xl flex items-center justify-center mx-auto mb-4 border-4 <?php echo e($order->payment_status == 'paid' || $order->payment_status == 'verified' ? 'border-green-200' : 'border-yellow-200'); ?>">
                        <svg class="w-8 h-8 <?php echo e($order->payment_status == 'paid' || $order->payment_status == 'verified' ? 'text-green-600 dark:text-green-400' : 'text-yellow-600 dark:text-yellow-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m4 0h1M4 6h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#6a4036] dark:text-[#f0e8e0] mb-2">
                        حالة الدفع
                    </h3>
                    <?php
                        $paymentText = match($order->payment_status) {
                            'pending' => 'قيد الانتظار',
                            'uploaded' => 'إيصال محمل',
                            'verified' => 'تمت المراجعة',
                            'paid' => 'مدفوع',
                            'failed' => 'فشل',
                            default => 'غير معروف'
                        };
                        $paymentClass = match($order->payment_status) {
                            'paid', 'verified' => 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900/60 dark:text-green-200',
                            'uploaded' => 'bg-orange-100 text-orange-800 border-orange-200 dark:bg-orange-900/60 dark:text-orange-200',
                            'pending' => 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-900/60 dark:text-blue-200',
                            'failed' => 'bg-red-100 text-red-800 border-red-200 dark:bg-red-900/60 dark:text-red-200',
                            default => 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800 dark:text-gray-200'
                        };
                    ?>
                    <span class="inline-block px-6 py-3 rounded-2xl border font-semibold text-sm <?php echo e($paymentClass); ?>">
                        <?php echo e($paymentText); ?>

                    </span>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="bg-white/80 dark:bg-[#2b1914] border border-[#e8dcd3] dark:border-[#3a231d] shadow-xl rounded-3xl p-8 sticky top-24">
                <h2 class="text-2xl font-bold text-[#6a4036] dark:text-[#f0e8e0] mb-8 underline">
                    ملخص الطلب
                </h2>
                <div class="space-y-4 text-lg">
                    <div class="flex justify-between py-2 border-b border-[#e8dcd3]/50">
                        <span class="text-gray-700 dark:text-gray-300">المجموع الفرعي</span>
                        <span class="font-bold text-[#a8664e]"><?php echo e(Number::currency($order->grand_total, 'ils')); ?></span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-[#e8dcd3]/50">
                        <span class="text-gray-700 dark:text-gray-300">الضرائب</span>
                        <span class="text-[#a8664e]">0 <?php echo e(Number::currency(0, 'ils')); ?></span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-[#e8dcd3]/50">
                        <span class="text-gray-700 dark:text-gray-300">الشحن</span>
                        <span class="text-[#a8664e]">مجاني</span>
                    </div>
                    <hr class="border-[#e7d6c8]">
                    <div class="flex justify-between text-2xl font-extrabold text-[#a8664e]">
                        <span>المجموع الكلي</span>
                        <span><?php echo e(Number::currency($order->grand_total, 'ils')); ?></span>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Back Button -->
    <div class="mt-12 text-center">
        <a wire:navigate href="/my-orders"
           class="inline-flex items-center gap-3 bg-[#f6ebe1] dark:bg-[#3a231d] border border-[#e7d6c8] text-[#6a4036] dark:text-[#f0e8e0] py-4 px-12 rounded-3xl font-bold shadow-lg hover:bg-[#e7d6c8] dark:hover:bg-[#4a2d20] transition-all duration-300">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            العودة للطلبات
        </a>
    </div>

</div>
<?php /**PATH C:\laragon\www\e-Commerce-arabic-backup\resources\views/livewire/orders-detail-page.blade.php ENDPATH**/ ?>