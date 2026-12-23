<div class="w-full max-w-[85rem] py-12 px-4 sm:px-6 lg:px-8 mx-auto">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-2xl mb-6">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <h1 class="text-3xl font-extrabold text-[#6a4036] dark:text-[#f0e8e0] mb-6">
        إتمام الطلب
    </h1>

    <form wire:submit.prevent="placeOrder">

        <div class="grid grid-cols-12 gap-6">

            <!-- LEFT SIDE -->
            <div class="md:col-span-12 lg:col-span-8 col-span-12">

                <div class="bg-white/80 dark:bg-[#2b1914] backdrop-blur-xl
                            border border-[#e8dcd3] dark:border-[#3a231d]
                            shadow-xl rounded-3xl p-6 sm:p-8">

                    <!-- Shipping Address -->
                    <div class="mb-8">

                        <h2 class="text-xl font-bold underline text-[#6a4036] dark:text-[#f0e8e0] mb-4">
                            عنوان الشحن
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- First Name -->
                            <div>
                                <label class="block mb-2 text-[#6a4036] dark:text-[#f0e8e0]">
                                    الاسم الأول
                                </label>
                                <input wire:model="first_name" type="text"
                                       class="w-full rounded-2xl border border-[#e8dcd3]
                                       bg-white/70 dark:bg-[#3a231d]
                                       py-3 px-4 text-[#6a4036] dark:text-[#f0e8e0]
                                       focus:ring-2 focus:ring-[#a8664e]
                                       transition <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="text-red-500 text-sm mt-1"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <!-- Last Name -->
                            <div>
                                <label class="block mb-2 text-[#6a4036] dark:text-[#f0e8e0]">
                                    الاسم الأخير
                                </label>
                                <input wire:model="last_name" type="text"
                                       class="w-full rounded-2xl border border-[#e8dcd3]
                                       bg-white/70 dark:bg-[#3a231d]
                                       py-3 px-4 text-[#6a4036] dark:text-[#f0e8e0]
                                       focus:ring-2 focus:ring-[#a8664e]
                                       transition <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="text-red-500 text-sm mt-1"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                        </div>

                        <!-- Phone -->
                        <div class="mt-6">
                            <label class="block mb-2 text-[#6a4036] dark:text-[#f0e8e0]">
                                رقم الهاتف
                            </label>
                            <input wire:model="phone" type="text"
                                   class="w-full rounded-2xl border border-[#e8dcd3]
                                   bg-white/70 dark:bg-[#3a231d]
                                   py-3 px-4 text-[#6a4036] dark:text-[#f0e8e0]
                                   focus:ring-2 focus:ring-[#a8664e]
                                   transition <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-red-500 text-sm mt-1"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                              <!-- City / State / Zip -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">

                                   <div>
                                <label class="block mb-2 text-[#6a4036] dark:text-[#f0e8e0]">
                                    المحافظة
                                </label>
                                <input wire:model="state" type="text"
                                       class="w-full rounded-2xl border border-[#e8dcd3]
                                       bg-white/70 dark:bg-[#3a231d]
                                       py-3 px-4 focus:ring-2 focus:ring-[#a8664e]
                                       <?php $__errorArgs = ['state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="text-red-500 text-sm mt-1"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div>
                                <label class="block mb-2 text-[#6a4036] dark:text-[#f0e8e0]">
                                    المدينة
                                </label>
                                <input wire:model="city" type="text"
                                       class="w-full rounded-2xl border border-[#e8dcd3]
                                       bg-white/70 dark:bg-[#3a231d]
                                       py-3 px-4 focus:ring-2 focus:ring-[#a8664e]
                                       <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="text-red-500 text-sm mt-1"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>



                            <div>
                                <label class="block mb-2 text-[#6a4036] dark:text-[#f0e8e0]">
                                    الرمز البريدي
                                </label>
                                <input wire:model="zip_code" type="text"
                                       class="w-full rounded-2xl border border-[#e8dcd3]
                                       bg-white/70 dark:bg-[#3a231d]
                                       py-3 px-4 focus:ring-2 focus:ring-[#a8664e]
                                       <?php $__errorArgs = ['zip_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['zip_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="text-red-500 text-sm mt-1"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                        </div>


                        <!-- Address -->
                        <div class="mt-6">
                            <label class="block mb-2 text-[#6a4036] dark:text-[#f0e8e0]">
                                العنوان
                            </label>
                            <input wire:model="street_address" type="text"
                                   class="w-full rounded-2xl border border-[#e8dcd3]
                                   bg-white/70 dark:bg-[#3a231d]
                                   py-3 px-4 text-[#6a4036] dark:text-[#f0e8e0]
                                   focus:ring-2 focus:ring-[#a8664e]
                                   transition <?php $__errorArgs = ['street_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['street_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-red-500 text-sm mt-1"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>


                    </div>

                   <!-- Payment -->
<div>
    <h2 class="text-lg font-semibold mb-4 text-[#6a4036] dark:text-[#f0e8e0]">
        اختر طريقة الدفع
    </h2>

    <ul class="grid gap-6 md:grid-cols-2">

        <!-- Bank Transfer -->
        <li>
            <input wire:model="payment_method"
                   class="hidden peer"
                   id="bank"
                   type="radio"
                   value="bank">

            <label for="bank"
                   class="flex items-center justify-between w-full p-5
                   rounded-2xl border border-[#e8dcd3]
                   cursor-pointer transition
                   peer-checked:border-[#a8664e]
                   hover:bg-[#f6ebe3] dark:hover:bg-[#3a231d]">

                <span class="font-semibold text-[#6a4036] dark:text-[#f0e8e0]">
                    تحويل بنكي
                </span>
            </label>
        </li>

        <!-- PalPay -->
        <li>
            <input wire:model="payment_method"
                   class="hidden peer"
                   id="palpay"
                   type="radio"
                   value="palpay">

            <label for="palpay"
                   class="flex items-center justify-between w-full p-5
                   rounded-2xl border border-[#e8dcd3]
                   cursor-pointer transition
                   peer-checked:border-[#a8664e]
                   hover:bg-[#f6ebe3] dark:hover:bg-[#3a231d]">

                <span class="font-semibold text-[#6a4036] dark:text-[#f0e8e0]">
                  محفظتي PalPay
                </span>
            </label>
        </li>



        <!-- Jawwal Pay -->
        <li>
            <input wire:model="payment_method"
                   class="hidden peer"
                   id="jawwalpay"
                   type="radio"
                   value="jawwalpay">

            <label for="jawwalpay"
                   class="flex items-center justify-between w-full p-5
                   rounded-2xl border border-[#e8dcd3]
                   cursor-pointer transition
                   peer-checked:border-[#a8664e]
                   hover:bg-[#f6ebe3] dark:hover:bg-[#3a231d]">

                <span class="font-semibold text-[#6a4036] dark:text-[#f0e8e0]">
                    Jawwal Pay
                </span>
            </label>
        </li>

    </ul>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['payment_method'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="text-red-500 text-sm mt-2"><?php echo e($message); ?></div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

                </div>
            </div>

            <!-- RIGHT SIDE -->





            <div class="md:col-span-12 lg:col-span-4 col-span-12 space-y-6">

                <div class="bg-white/80 dark:bg-[#2b1914]
            border border-[#e8dcd3] dark:border-[#3a231d]
            shadow-xl rounded-3xl p-6">

    <!-- Title -->
    <h2 class="text-lg font-bold text-[#6a4036] dark:text-[#f0e8e0] mb-4">
        ملخص السلة
    </h2>

    <!-- Items -->
    <ul class="divide-y divide-gray-200 dark:divide-gray-700" role="list">

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $cart_items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ci): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <li wire:key="cart-<?php echo e($ci['product_id']); ?>" class="py-4">

                <div class="flex items-center justify-between">

                    <!-- Left Side -->
                    <div class="flex items-center gap-4">

                        <!-- Image -->
                        <div class="flex-shrink-0">
                            <img
                                src="<?php echo e(url('storage/'.$ci['image'])); ?>"
                                alt="<?php echo e($ci['name']); ?>"
                                class="w-14 h-14 rounded-full object-cover border border-[#e8dcd3]"
                            >
                        </div>

                        <!-- Name + Quantity -->
                        <div>
                            <p class="text-sm font-semibold text-[#6a4036] dark:text-[#f0e8e0]">
                                <?php echo e($ci['name']); ?>

                            </p>

                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                الكمية: <?php echo e($ci['quantity']); ?>

                            </p>
                        </div>

                    </div>

                    <!-- Right Side (Price) -->
                    <div class="text-base font-bold text-[#a8664e]">
                        <?php echo e(Number::currency($ci['total_amount'],'ils')); ?>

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
            <?php echo e(Number::currency($grand_total,'ils')); ?>

        </span>

    </div>

</div>

                <!-- Order Summary -->
                <div class="bg-white/80 dark:bg-[#2b1914]
                            border border-[#e8dcd3] dark:border-[#3a231d]
                            shadow-xl rounded-3xl p-6">

                    <h2 class="text-xl font-bold underline text-[#6a4036] dark:text-[#f0e8e0] mb-4">
                        ملخص الطلب
                    </h2>

                    <div class="flex justify-between mb-2 font-semibold">
                        <span>المجموع الفرعي</span>
                        <span><?php echo e(Number::currency($grand_total,'ils')); ?></span>
                    </div>

                    <div class="flex justify-between mb-2 font-semibold">
                        <span>الضرائب</span>
                        <span><?php echo e(Number::currency(0,'ils')); ?></span>
                    </div>

                    <div class="flex justify-between mb-2 font-semibold">
                        <span>تكلفة الشحن</span>
                        <span><?php echo e(Number::currency(0,'ils')); ?></span>
                    </div>

                    <hr class="my-4 border-[#e8dcd3]">

                    <div class="flex justify-between text-lg font-bold text-[#a8664e]">
                        <span>المجموع الكلي</span>
                        <span><?php echo e(Number::currency($grand_total,'ils')); ?></span>
                    </div>

                </div>

                <!-- Submit -->
                <button type="submit"
                        class="w-full bg-[#a8664e] hover:bg-[#8d4e39]
                        text-white py-4 rounded-2xl font-semibold
                        shadow-lg transition">

                    <span wire:loading.remove>تأكيد الطلب</span>
                    <span wire:loading>جارٍ المعالجة...</span>
                </button>

            </div>

        </div>

    </form>
</div>
<?php /**PATH C:\laragon\www\e-Commerce-arabic-backup\resources\views/livewire/checkout-page.blade.php ENDPATH**/ ?>