<div class="w-full max-w-[85rem] py-16 px-4 sm:px-6 lg:px-8 mx-auto">
    <div class="flex justify-center items-center min-h-[70vh]">
        <main class="w-full max-w-md">

            <div class="bg-white border border-[#f1e3d7] rounded-2xl shadow-sm p-8">

                <!-- Header -->
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold text-[#9c401b]">
                        إعادة تعيين كلمة المرور
                    </h1>

                    <p class="mt-2 text-sm text-gray-600">
                        تذكرت كلمة المرور؟
                        <a wire:navigate href="/login" class="text-[#9c401b] font-medium hover:underline">
                            تسجيل الدخول
                        </a>
                    </p>
                </div>

                <hr class="mb-6 border-[#f1e3d7]">

                <!-- Form -->
                <form wire:submit.prevent="save">

                    @if (session('success'))
                    <div class="bg-green-100 text-green-700 text-sm rounded-xl p-3 mb-4">
                        {{ session('success') }}
                    </div>
                    @endif

                    @if (session('error'))
                    <div class="bg-red-100 text-red-700 text-sm rounded-xl p-3 mb-4">
                        {{ session('error') }}
                    </div>
                    @endif

                    <div class="space-y-5">

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm mb-2 font-medium">
                                كلمة المرور الجديدة
                            </label>

                            <div class="relative">
                                <input type="password" id="password" wire:model.defer="password" class="w-full px-4 py-3 bg-[#fdf7f2] border border-[#e7d6c8] rounded-xl text-sm focus:outline-none focus:border-[#9c401b]
                       @error('password') border-red-500 @enderror">

                                @error('password')
                                <div class="absolute inset-y-0 end-0 flex items-center pe-3 pointer-events-none">
                                    <svg class="h-5 w-5 text-red-500" viewBox="0 0 16 16" fill="currentColor">
                                        <path
                                            d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4zm.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2z" />
                                    </svg>
                                </div>
                                <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm mb-2 font-medium">
                                تأكيد كلمة المرور
                            </label>

                            <div class="relative">
                                <input type="password" id="password_confirmation"
                                    wire:model.defer="password_confirmation" class="w-full px-4 py-3 bg-[#fdf7f2] border border-[#e7d6c8] rounded-xl text-sm focus:outline-none focus:border-[#9c401b]
                       @error('password_confirmation') border-red-500 @enderror">

                                @error('password_confirmation')
                                <div class="absolute inset-y-0 end-0 flex items-center pe-3 pointer-events-none">
                                    <svg class="h-5 w-5 text-red-500" viewBox="0 0 16 16" fill="currentColor">
                                        <path
                                            d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4zm.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2z" />
                                    </svg>
                                </div>
                                <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full py-3 rounded-xl bg-[#9c401b] text-white font-semibold hover:bg-[#7a3216] transition duration-200 disabled:opacity-50">
                            إعادة تعيين كلمة المرور
                        </button>

                    </div>
                </form>

            </div>
        </main>
    </div>
</div>