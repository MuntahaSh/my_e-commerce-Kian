<div dir="rtl" class="w-full bg-[#fdf7f2] text-[#6a4036]">

    <section class="w-full max-w-[85rem] py-12 px-4 sm:px-6 lg:px-8 mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            {{-- Sidebar --}}
            <div class="lg:col-span-1 space-y-6">
                {{-- Categories --}}
                <div class="p-6 bg-white rounded-2xl shadow-sm border border-[#f1e3d7]">
                    <h2 class="text-2xl font-bold mb-4">الأقسام</h2>
                    <div class="w-16 h-1 bg-[#9c401b] mb-6 rounded-full"></div>

                    @foreach ($categories as $category)
                    <label class="flex items-center mb-3 cursor-pointer" wire:key="{{$category->id}}">
                        <input type="checkbox" wire:model.live="selected_categories" value="{{$category->id}}"
                            class="w-4 h-4 ml-2 accent-[#9c401b]">
                        <span class="text-lg">{{$category->name}}</span>
                    </label>
                    @endforeach
                </div>

                {{-- Brands --}}
                <div class="p-6 bg-white rounded-2xl shadow-sm border border-[#f1e3d7]">
                    <h2 class="text-2xl font-bold mb-4">الماركات</h2>
                    <div class="w-16 h-1 bg-[#9c401b] mb-6 rounded-full"></div>

                    @foreach ($brands as $brand)
                    <label class="flex items-center mb-3 cursor-pointer" wire:key="{{$brand->id}}">
                        <input type="checkbox" wire:model.live="selected_brands" value="{{$brand->id}}"
                            class="w-4 h-4 ml-2 accent-[#9c401b]">
                        <span class="text-lg">{{$brand->name}}</span>
                    </label>
                    @endforeach
                </div>


                {{-- Price --}}
                <div class="p-6 bg-white rounded-2xl shadow-sm border border-[#f1e3d7]">
                    <h2 class="text-2xl font-bold mb-4">السعر</h2>
                    <div class="w-16 h-1 bg-[#9c401b] mb-6 rounded-full"></div>

                    <div class="mb-3 font-semibold text-[#9c401b]">
                        {{Number::currency($price_rang,"ILS")}}
                    </div>

                    <input type="range" wire:model.live="price_rang" max="500000" step="1000"
                        class="w-full accent-[#9c401b]">

                    <div class="flex justify-between mt-2 text-sm">
                        <span>{{Number::currency(100,"ILS")}}</span>
                        <span>{{Number::currency(500000,"ILS")}}</span>
                    </div>
                </div>

            </div>

            {{-- Products --}}
            <div class="lg:col-span-3">
                {{-- Sort --}}
                <div
                    class="flex justify-between items-center mb-6 bg-white p-4 rounded-2xl border border-[#f1e3d7] shadow-sm">
                    <h3 class="font-bold">المنتجات</h3>

                    <div x-data="{ open: false }" class="relative">
                        <select wire:model.live="sort" @focus="open = true" @blur="open = false" class="appearance-none bg-[#fdf7f2] border border-[#e7d6c8]
           rounded-xl px-4 py-2 pl-10
           focus:outline-none focus:border-[#9c401b] cursor-pointer w-auto">

                            <option value="latest">الأحدث</option>
                            <option value="price">حسب السعر</option>
                        </select>

                        {{-- Custom Arrow --}}
                        <div class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                            <svg :class="open ? 'rotate-180' : 'rotate-0'"
                                class="w-4 h-4 text-[#6a4036] transition-transform duration-200" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Grid --}}
                <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">

                    @foreach ($products as $product)
                    <div class="bg-white rounded-2xl border border-[#f1e3d7] shadow-sm hover:shadow-md transition"
                        wire:key="{{$product->id}}">

                        <a wire:navigate href="/products/{{$product->slug}}">
                            <img src="{{url('storage/'.$product->images[0])}}"
                                class="w-full h-56 object-cover rounded-t-2xl" alt="{{$product->name}}">
                        </a>

                        <div class="p-4">
                            <h3 class="text-lg font-semibold mb-2">
                                {{$product->name}}
                            </h3>

                            <p class="text-[#9c401b] font-bold text-lg">
                                {{$product->price}}
                            </p>
                        </div>

                        <div class="p-4 border-t border-[#f1e3d7] text-center">
                            <a wire:click.prevent="addToCart({{$product->id}})" href="#" class="inline-flex items-center justify-center
                                          bg-[#9c401b] text-white
                                          px-4 py-2 rounded-xl
                                          hover:bg-[#7d2f12] transition">

                                <span wire:loading.remove wire:target="addToCart({{$product->id}})">
                                    أضف للسلة
                                </span>

                                <span wire:loading wire:target="addToCart({{$product->id}})">
                                    جاري الإضافة...
                                </span>
                            </a>
                        </div>

                    </div>
                    @endforeach

                </div>

                {{-- Pagination --}}
                <div class="mt-10">
                    {{$products->links()}}
                </div>

            </div>
        </div>
    </section>
</div>