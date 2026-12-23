<div class="w-full max-w-[85rem] py-12 px-4 sm:px-6 lg:px-8 mx-auto">

    <h1 class="text-3xl font-extrabold text-[#6a4036] dark:text-[#f0e8e0] mb-6">
        رفع إيصال الدفع
    </h1>

    <div class="grid grid-cols-12 gap-6">

        <!-- LEFT SIDE -->
        <div class="md:col-span-12 lg:col-span-8 col-span-12">

            <div class="bg-white/80 dark:bg-[#2b1914] backdrop-blur-xl
                        border border-[#e8dcd3] dark:border-[#3a231d]
                        shadow-xl rounded-3xl p-6 sm:p-8">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('success')): ?>
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-xl">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <h2 class="text-xl font-bold underline text-[#6a4036] dark:text-[#f0e8e0] mb-6">
                    معلومات الطلب
                </h2>

                <div class="space-y-3 text-[#6a4036] dark:text-[#f0e8e0]">

                    <p>
                        رقم الطلب:
                        <span class="font-bold"><?php echo e($order->id); ?></span>
                    </p>

                    <p>
                        طريقة الدفع:
                        <span class="font-bold"><?php echo e($order->payment_method); ?></span>
                    </p>

                    <p>
                        المبلغ الكلي:
                        <span class="font-bold">
                            <?php echo e(Number::currency($order->grand_total,'ils')); ?>

                        </span>
                    </p>

                </div>

                <hr class="my-6 border-[#e8dcd3]">

                <form wire:submit.prevent="uploadReceipt">

                    <div class="mb-6">

                        <label class="block mb-2 text-[#6a4036] dark:text-[#f0e8e0]">
                            رفع إيصال الدفع
                        </label>

                        <input type="file"
                               wire:model="receipt"
                               class="w-full rounded-2xl border border-[#e8dcd3]
                               bg-white/70 dark:bg-[#3a231d]
                               py-3 px-4
                               focus:ring-2 focus:ring-[#a8664e]">

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['receipt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-red-500 text-sm mt-1">
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div wire:loading wire:target="receipt"
                             class="text-sm text-gray-500 mt-2">
                            Uploading...
                        </div>

                    </div>

                    <button type="submit"
                            class="w-full bg-[#a8664e] hover:bg-[#8d4e39]
                            text-white py-4 rounded-2xl font-semibold
                            shadow-lg transition">
 <span wire:loading.remove>رفع الإيصال</span>
                    <span wire:loading>جارٍ الرفع...</span>


                    </button>

                </form>

                <hr class="my-6 border-[#e8dcd3]">

                <div class="text-[#6a4036] dark:text-[#f0e8e0]">

                    <h3 class="font-semibold mb-2">
                        تعليمات الدفع
                    </h3>

                    <ul class="list-disc ms-6 space-y-1">

                        <li>PalPay : 0595408482</li>
                        <li>Jawwal Pay : 0595408482</li>
                        <li>Bank Account : ---------</li>

                    </ul>

                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="md:col-span-12 lg:col-span-4 col-span-12">

            <div class="bg-white/80 dark:bg-[#2b1914]
                        border border-[#e8dcd3] dark:border-[#3a231d]
                        shadow-xl rounded-3xl p-6">

                <h2 class="text-lg font-bold text-[#6a4036] dark:text-[#f0e8e0] mb-4">
                    منتجات الطلب
                </h2>

                <ul class="divide-y divide-gray-200">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $order->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

      <li wire:key="cart-<?php echo e($item['product_id']); ?>" class="py-4">

                <div class="flex items-center justify-between">

                    <!-- Left Side -->
                    <div class="flex items-center gap-4">

                        <!-- Image -->
                        <div class="flex-shrink-0">
                            <img
                                src="<?php echo e(asset('storage/' . $item->product->images[0] ?? 'images/no-image.png')); ?>"
                                alt="<?php echo e($item['name']); ?>"
                                class="w-14 h-14 rounded-full object-cover border border-[#e8dcd3]"
                            >
                        </div>

                        <!-- Name + Quantity -->
                        <div>
                            <p class="text-sm font-semibold text-[#6a4036] dark:text-[#f0e8e0]">
                                <?php echo e($item['name']); ?>

                            </p>

                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                الكمية: <?php echo e($item['quantity']); ?>

                            </p>
                        </div>

                    </div>

                    <!-- Right Side (Price) -->
                    <div class="text-base font-bold text-[#a8664e]">
                        <?php echo e(Number::currency($item['total_amount'],'ils')); ?>

                    </div>

                </div>

            </li>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </ul>

                   <!-- Total -->
    <div class="flex justify-between items-center mt-6 pt-4 border-t border-[#e8dcd3] dark:border-[#3a231d]">

        <span class="text-lg font-bold text-[#6a4036] dark:text-[#f0e8e0]">
            المجموع الكلي
        </span>

        <span class="text-lg font-extrabold text-[#a8664e]">
            <?php echo e(Number::currency($order->grand_total,'ils')); ?>

        </span>

    </div>


            </div>

        </div>

    </div>

</div>
<?php /**PATH C:\laragon\www\e-Commerce-arabic-backup\resources\views/livewire/upload-receipt.blade.php ENDPATH**/ ?>