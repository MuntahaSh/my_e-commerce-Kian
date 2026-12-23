<div class="w-full max-w-[85rem] py-12 px-4 sm:px-6 lg:px-8 mx-auto">

    <div class="text-center mb-12">
        <div class="w-24 h-24 bg-[#f6ebe1]/80 dark:bg-[#4a2d20]/50 rounded-3xl flex items-center justify-center mx-auto mb-6 border-4 border-[#e7d6c8] dark:border-[#5a3624]/50 shadow-lg">
            <svg class="w-12 h-12 text-[#a8664e] dark:text-[#e2cd9d]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <h1 class="text-4xl font-extrabold text-[#6a4036] dark:text-[#f0e8e0] mb-4">
            شكراً لك! تم استلام طلبك بنجاح
        </h1>
        <p class="text-xl text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
            سنقوم بمعالجة طلبك قريباً. يمكنك متابعة حالة الطلب من صفحة  طلباتي.
        </p>
    </div>

    <div class="grid grid-cols-12 gap-8">

        <!-- Order Summary -->
        <div class="md:col-span-12 lg:col-span-8">
            <div class="bg-white/80 dark:bg-[#2b1914] backdrop-blur-xl border border-[#e8dcd3] dark:border-[#3a231d] shadow-xl rounded-3xl p-8">

                <!-- Payment Status Badge -->
                <div class="mb-8 text-center">
                    @if($order->payment_status == 'paid')
                        <span class="px-6 py-3 text-sm font-bold bg-green-100 text-green-800 rounded-2xl border border-green-200">
                            ✅ الدفع مكتمل
                        </span>
                    @elseif($order->payment_status == 'uploaded')
                        <span class="px-6 py-3 text-sm font-bold bg-yellow-100 text-yellow-800 rounded-2xl border border-yellow-200">
                            📄 تم تحميل اشعار الدفع  - في انتظار المراجعة
                        </span>
                    @elseif($order->payment_status == 'pending')
                        <span class="px-6 py-3 text-sm font-bold bg-blue-100 text-blue-800 rounded-2xl border border-blue-200">
                            ⏳ الدفع قيد الانتظار
                        </span>
                    @else
                        <span class="px-6 py-3 text-sm font-bold bg-red-100 text-red-800 rounded-2xl border border-red-200">
                            ❌ فشل في الدفع
                        </span>
                    @endif
                </div>

                <!-- Address -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-[#6a4036] dark:text-[#f0e8e0] mb-6 underline">
                        عنوان التسليم
                    </h2>
                    <div class="bg-[#f8f4f0] dark:bg-[#3a231d] p-6 rounded-2xl border border-[#e7d6c8] dark:border-[#4a2d20]">
                        <div class="flex flex-wrap items-start gap-4 mb-4">
                            <div class="flex-1 min-w-[200px]">
                                <p class="text-lg font-semibold text-[#6a4036] dark:text-[#f0e8e0]">
                                    {{ $order->address->first_name }} {{ $order->address->last_name }}
                                </p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    هاتف: {{ $order->address->phone }}
                                </p>
                            </div>
                            <div class="flex-1 min-w-[200px]">
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    {{ $order->address->street_address }}
                                </p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    {{ $order->address->city }}، {{ $order->address->state }} {{ $order->address->zip_code }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items Summary -->
                <div>
                    <h2 class="text-2xl font-bold text-[#6a4036] dark:text-[#f0e8e0] mb-6 underline">
                        تفاصيل الطلب
                    </h2>
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-4 p-4 bg-[#f6ebe1]/50 dark:bg-[#3a231d]/50 rounded-2xl border border-[#e7d6c8] dark:border-[#4a2d20]">
                                <img src="{{ asset('storage/' . $item->product->images[0] ?? 'images/no-image.png') }}"
                                     alt="{{ $item->product->name }}"
                                     class="w-16 h-16 rounded-xl object-cover border border-[#e8dcd3]">
                                <div class="flex-1">
                                    <p class="font-semibold text-[#6a4036] dark:text-[#f0e8e0]">
                                        {{ $item->product->name }}
                                    </p>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">
                                        الكمية: {{ $item->quantity }} × {{ Number::currency($item->unite_amount, 'ils') }}
                                    </p>
                                </div>
                                <div class="font-bold text-[#a8664e]">
                                    {{ Number::currency($item->total_amount, 'ils') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

        <!-- Order Summary Card -->
        <div class="md:col-span-12 lg:col-span-4 space-y-6">

            <!-- Order Info Card -->
            <div class="bg-white/80 dark:bg-[#2b1914] border border-[#e8dcd3] dark:border-[#3a231d] shadow-xl rounded-3xl p-8">
                <h3 class="text-xl font-bold text-[#6a4036] dark:text-[#f0e8e0] mb-6">
                    ملخص الطلب
                </h3>
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-300">رقم الطلب:</span>
                        <span class="font-bold text-[#6a4036] dark:text-[#f0e8e0]">{{ $order->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-300">التاريخ:</span>
                        <span class="font-bold text-[#6a4036] dark:text-[#f0e8e0]">{{ $order->created_at->format('Y-m-d') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-300">طريقة الدفع:</span>
                        <span class="font-bold text-[#6a4036] dark:text-[#f0e8e0]">
                            @if($order->payment_method == 'bank') تحويل بنكي
                            @elseif($order->payment_method == 'palpay') PalPay
                            @elseif($order->payment_method == 'jawwalpay') JawwalPay
                            @endif
                        </span>
                    </div>
                    <hr class="border-[#e7d6c8] dark:border-[#4a2d20]">
                    <div class="flex justify-between text-xl font-extrabold text-[#a8664e]">
                        <span>المجموع النهائي</span>
                        <span>{{ Number::currency($order->grand_total, 'ils') }}</span>
                    </div>
                </div>
            </div>

            @if($order->payment_receipt)
            <!-- Receipt Link -->
            <div class="bg-white/80 dark:bg-[#2b1914] border border-[#e8dcd3] dark:border-[#3a231d] shadow-xl rounded-3xl p-6 text-center">
                <h3 class="text-lg font-bold text-[#6a4036] dark:text-[#f0e8e0] mb-4">
                    الاشعار المحمل
                </h3>
                <a href="{{ asset('storage/' . $order->payment_receipt) }}" target="_blank"
                   class="inline-flex items-center gap-2 bg-[#a8664e] hover:bg-[#8d4e39] text-white px-6 py-3 rounded-2xl font-semibold transition shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    عرض الاشعار
                </a>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="space-y-4">
                <a wire:navigate href="/products"
                   class="block w-full bg-[#f6ebe1] dark:bg-[#3a231d] border border-[#e7d6c8] dark:border-[#4a2d20] text-[#6a4036] dark:text-[#f0e8e0] py-4 px-6 rounded-3xl font-semibold text-center hover:bg-[#e7d6c8] dark:hover:bg-[#4a2d20] transition shadow-lg">
                    🛍️ متابعة التسوق
                </a>
                <a wire:navigate href="/my-orders"
                   class="block w-full bg-[#a8664e] hover:bg-[#8d4e39] text-white py-4 px-6 rounded-3xl font-semibold text-center shadow-lg transition">
                    📋  طلباتي
                </a>
            </div>

        </div>

    </div>

</div>

