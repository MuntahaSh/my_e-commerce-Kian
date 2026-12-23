<div class="w-full max-w-[85rem] py-16 px-4 sm:px-6 lg:px-8 mx-auto">
    <div class="flex justify-center items-center min-h-[70vh]">

        <main class="w-full max-w-md">

            <div class="bg-white border border-[#f1e3d7] rounded-2xl shadow-sm p-8">

                <!-- Header -->
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold text-[#9c401b]">تسجيل الدخول</h1>
                    <p class="mt-2 text-sm text-gray-600">
                        ليس لديك حساب؟
                        <a wire:navigate href="/register" class="text-[#9c401b] font-medium hover:underline">
                            إنشاء حساب جديد
                        </a>
                    </p>
                </div>

                <hr class="mb-6 border-[#f1e3d7]">

                <!-- Form -->
                <form wire:submit.prevent="login" class="space-y-5">

                    @if (session('error'))
                    <div class="bg-red-100 text-red-600 text-sm rounded-xl p-3">
                        {{ session('error') }}
                    </div>
                    @endif

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm mb-2 font-medium">
                            البريد الإلكتروني
                        </label>

                        <input type="email" id="email" wire:model="email" class="w-full px-4 py-3 bg-[#fdf7f2] border border-[#e7d6c8] rounded-xl text-sm
                                   focus:outline-none focus:border-[#9c401b]
                                   @error('email') border-red-500 @enderror">

                        @error('email')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-sm font-medium">
                                كلمة المرور
                            </label>

                            <a wire:navigate href="/forgot" class="text-sm text-[#9c401b] hover:underline">
                                نسيت كلمة المرور؟
                            </a>
                        </div>

                        <input type="password" id="password" wire:model="password" class="w-full px-4 py-3 bg-[#fdf7f2] border border-[#e7d6c8] rounded-xl text-sm
                                   focus:outline-none focus:border-[#9c401b]
                                   @error('password') border-red-500 @enderror">

                        @error('password')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Button -->
                    <button type="submit" class="w-full py-3 rounded-xl bg-[#9c401b] text-white font-semibold
                               hover:bg-[#7a3216] transition duration-200
                               disabled:opacity-50">
                        تسجيل الدخول
                    </button>

                </form>
            </div>
        </main>
    </div>
</div>