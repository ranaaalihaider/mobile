@extends('layouts.app')

@section('content')
    <div class="flex flex-col min-h-[calc(100dvh-3.5rem)] bg-white px-6 pt-8 pb-4 relative">
        <!-- Back Button -->
        <a href="{{ route('login') }}"
            class="absolute top-6 left-6 p-2 bg-stone-50 rounded-full text-stone-400 hover:text-emerald-600 transition-colors z-10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
        </a>

        <!-- Header -->
        <div class="text-center space-y-3 mb-10 mt-12">
            <h1 class="text-2xl font-bold text-emerald-900 tracking-tight">
                @trans('Create Account')
            </h1>
            <p class="text-stone-500 text-sm max-w-xs mx-auto leading-relaxed">
                @trans('Join to shop fresh local produce')
            </p>
        </div>

        <!-- Form -->
        <div class="w-full max-w-sm mx-auto">
            <form method="POST" action="{{ route('register.buyer') }}" class="space-y-6" id="registerForm">
                @csrf

                <!-- Full Name -->
                <div class="space-y-4">
                    <div
                        class="relative group bg-white rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] ring-1 ring-stone-200 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-300 overflow-hidden">
                        <div class="flex items-center h-16 px-4">
                            <input type="text" name="name" id="name" required autocomplete="name"
                                placeholder="@trans('Full Name')"
                                class="block w-full h-full text-lg font-bold text-stone-900 bg-transparent border-0 focus:ring-0 placeholder-stone-300 tracking-wide">
                        </div>
                    </div>
                </div>

                <!-- Hidden Phone Input -->
                <input type="hidden" name="phone" id="full_phone">

                <!-- Phone Input Group -->
                <div class="space-y-4">
                    <div
                        class="relative group bg-white rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] ring-1 ring-stone-200 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-300 overflow-hidden">
                        <div class="flex items-center h-16">
                            <!-- Country Code -->
                            <div
                                class="relative h-full flex items-center border-r border-stone-100 bg-stone-50/50 w-[5.5rem]">
                                <input type="text" id="country_code" value="+961"
                                    class="w-full h-full text-center bg-transparent border-0 focus:ring-0 text-stone-700 font-bold text-lg p-0"
                                    placeholder="+961">
                            </div>

                            <!-- Phone Input -->
                            <input type="tel" id="phone_input" required autocomplete="tel" placeholder="03 123 456"
                                class="block w-full h-full px-5 text-xl font-bold text-stone-900 bg-transparent border-0 focus:ring-0 placeholder-stone-300 tracking-wide">
                        </div>
                    </div>
                    @error('phone')
                        <p class="text-xs text-red-600 font-medium flex items-center gap-1.5 px-2">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Action Button -->
                <button type="submit"
                    class="w-full flex justify-center py-4 rounded-2xl text-lg font-bold text-white bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] transition-all shadow-[0_4px_14px_0_rgba(5,150,105,0.39)] hover:shadow-[0_6px_20px_rgba(5,150,105,0.23)]">
                    @trans('Create Account')
                </button>
            </form>

            <div class="mt-8 text-center space-y-4">
                <p class="text-xs text-stone-400">
                    @trans('By registering, you agree to our') <a href="#"
                        class="font-bold text-emerald-600 hover:underline">@trans('Terms')</a>
                </p>
                <a href="{{ route('login') }}" class="block font-medium text-emerald-700 text-sm hover:underline">
                    @trans('Already have an account? Log in')
                </a>
            </div>
        </div>

        <script>
            document.getElementById('registerForm').addEventListener('submit', function (e) {
                const countryCode = document.getElementById('country_code').value.trim();
                const phoneNumber = document.getElementById('phone_input').value.trim();
                const cleanPhone = phoneNumber.replace(/\s+/g, '');
                const cleanCode = countryCode.replace(/\s+/g, '');
                document.getElementById('full_phone').value = cleanCode + cleanPhone;
            });
        </script>
    </div>
@endsection