<div class="w-full max-w-[85rem] py-12 px-4 sm:px-6 lg:px-8 mx-auto">

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-2xl mb-6">
            {{ session('error') }}
        </div>
    @endif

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
                                       transition @error('first_name') border-red-500 @enderror">
                                @error('first_name')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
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
                                       transition @error('last_name') border-red-500 @enderror">
                                @error('last_name')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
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
                                   transition @error('phone') border-red-500 @enderror">
                            @error('phone')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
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
                                       @error('state') border-red-500 @enderror">
                                @error('state')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-2 text-[#6a4036] dark:text-[#f0e8e0]">
                                    المدينة
                                </label>
                                <input wire:model="city" type="text"
                                       class="w-full rounded-2xl border border-[#e8dcd3]
                                       bg-white/70 dark:bg-[#3a231d]
                                       py-3 px-4 focus:ring-2 focus:ring-[#a8664e]
                                       @error('city') border-red-500 @enderror">
                                @error('city')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>



                            <div>
                                <label class="block mb-2 text-[#6a4036] dark:text-[#f0e8e0]">
                                    الرمز البريدي
                                </label>
                                <input wire:model="zip_code" type="text"
                                       class="w-full rounded-2xl border border-[#e8dcd3]
                                       bg-white/70 dark:bg-[#3a231d]
                                       py-3 px-4 focus:ring-2 focus:ring-[#a8664e]
                                       @error('zip_code') border-red-500 @enderror">
                                @error('zip_code')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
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
                                   transition @error('street_address') border-red-500 @enderror">
                            @error('street_address')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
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

    @error('payment_method')
        <div class="text-red-500 text-sm mt-2">{{ $message }}</div>
    @enderror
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

        @foreach ($cart_items as $ci)

            <li wire:key="cart-{{ $ci['product_id'] }}" class="py-4">

                <div class="flex items-center justify-between">

                    <!-- Left Side -->
                    <div class="flex items-center gap-4">

                        <!-- Image -->
                        <div class="flex-shrink-0">
                            <img
                                src="{{ url('storage/'.$ci['image']) }}"
                                alt="{{ $ci['name'] }}"
                                class="w-14 h-14 rounded-full object-cover border border-[#e8dcd3]"
                            >
                        </div>

                        <!-- Name + Quantity -->
                        <div>
                            <p class="text-sm font-semibold text-[#6a4036] dark:text-[#f0e8e0]">
                                {{ $ci['name'] }}
                            </p>

                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                الكمية: {{ $ci['quantity'] }}
                            </p>
                        </div>

                    </div>

                    <!-- Right Side (Price) -->
                    <div class="text-base font-bold text-[#a8664e]">
                        {{ Number::currency($ci['total_amount'],'ils') }}
                    </div>

                </div>

            </li>

        @endforeach

    </ul>

    <!-- Total -->
    <div class="flex justify-between items-center mt-6 pt-4 border-t border-[#e8dcd3] dark:border-[#3a231d]">

        <span class="text-lg font-bold text-[#6a4036] dark:text-[#f0e8e0]">
            المجموع الكلي
        </span>

        <span class="text-lg font-extrabold text-[#a8664e]">
            {{ Number::currency($grand_total,'ils') }}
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
                        <span>{{ Number::currency($grand_total,'ils') }}</span>
                    </div>

                    <div class="flex justify-between mb-2 font-semibold">
                        <span>الضرائب</span>
                        <span>{{ Number::currency(0,'ils') }}</span>
                    </div>

                    <div class="flex justify-between mb-2 font-semibold">
                        <span>تكلفة الشحن</span>
                        <span>{{ Number::currency(0,'ils') }}</span>
                    </div>

                    <hr class="my-4 border-[#e8dcd3]">

                    <div class="flex justify-between text-lg font-bold text-[#a8664e]">
                        <span>المجموع الكلي</span>
                        <span>{{ Number::currency($grand_total,'ils') }}</span>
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
