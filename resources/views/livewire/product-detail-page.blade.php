<div dir="rtl" class="w-full bg-[#fdf7f2] text-[#6a4036]">

    <section class="w-full max-w-[85rem] py-14 px-4 sm:px-6 lg:px-8 mx-auto">

        <div class="grid md:grid-cols-2 gap-12 bg-white rounded-3xl p-8 border border-[#f1e3d7] shadow-sm">

            {{-- Images --}}
            <div x-data="{ mainImage: '{{url('storage/'.$product->images[0])}}' }" class="space-y-6">

                <div class="rounded-2xl overflow-hidden border border-[#f1e3d7]">
                    <img x-bind:src="mainImage" class="w-full h-[450px] object-cover transition duration-300">
                </div>

                {{-- Thumbnails --}}
                <div class="grid grid-cols-4 gap-4">
                    @foreach ($product->images as $image)
                    <div x-on:click="mainImage='{{url('storage/'.$image)}}'"
                        class="cursor-pointer rounded-xl overflow-hidden border border-[#f1e3d7] hover:border-[#9c401b] transition">

                        <img src="{{url('storage/'.$image)}}" class="h-24 w-full object-cover">
                    </div>
                    @endforeach
                </div>

            </div>
            {{-- Product Info --}}
            <div class="space-y-8">

                <div>
                    <h1 class="text-4xl font-bold mb-4">
                        {{$product->name}}
                    </h1>

                    <div class="text-3xl font-bold text-[#9c401b] mb-6">
                        {{Number::currency($product->price,'ILS')}}
                    </div>

                    <div class="prose max-w-none text-[#6a4036]">
                        {!!Str::markdown($product->description)!!}
                    </div>
                </div>

                {{-- Quantity --}}
                <div class="w-40">
                    <label class="block mb-3 font-semibold">الكمية</label>

                    <div class="flex items-center border border-[#e7d6c8] rounded-xl overflow-hidden">

                        <button wire:click="decreaseQuantity"
                            class="px-4 py-2 bg-[#f6ebe1] hover:bg-[#e7d6c8] text-xl transition">
                            -
                        </button>

                        <input wire:model="quantity" type="number" readonly
                            class="w-full text-center py-2 bg-white outline-none">

                        <button wire:click="increaseQuantity"
                            class="px-4 py-2 bg-[#f6ebe1] hover:bg-[#e7d6c8] text-xl transition">
                            +
                        </button>

                    </div>
                </div>

                {{-- Add To Cart --}}
                <div>
                    <button wire:click="addToCart({{$product->id}})" class="w-full md:w-1/2 bg-[#9c401b] text-white
                   py-4 rounded-2xl font-semibold
                   hover:bg-[#7d2f12] transition">

                        <span wire:loading.remove wire:target="addToCart({{$product->id}})">
                            أضف إلى السلة
                        </span>

                        <span wire:loading wire:target="addToCart({{$product->id}})">
                            جاري الإضافة...
                        </span>

                    </button>
                </div>

            </div>

        </div>

    </section>

</div>