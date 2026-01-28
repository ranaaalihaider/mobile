@extends('layouts.app')

@section('content')
    <div class="flex flex-col min-h-[calc(100dvh-3.5rem)] bg-white px-6 pt-12 pb-4">

        <!-- Header -->
        <div class="text-center space-y-3 mb-10">
            <h1 class="text-2xl font-bold text-emerald-900 tracking-tight">
                @trans('Enter your phone number')
            </h1>
            <p class="text-stone-500 text-sm max-w-xs mx-auto leading-relaxed">
                @trans('We will send you a verification code to sign in or create an account.')
            </p>
        </div>

        <!-- Form / Content -->
        <div class="w-full max-w-sm mx-auto">
            @auth
                <div class="text-center space-y-6">
                    <div class="mx-auto h-20 w-20 bg-emerald-100 rounded-full flex items-center justify-center shadow-inner">
                        <span class="text-emerald-600 font-bold text-3xl">{{ substr(Auth::user()->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-stone-900">{{ Auth::user()->name }}</h3>
                        <p class="text-sm text-stone-500">@trans('You are logged in.')</p>
                    </div>

                    <a href="{{ route('dashboard') }}"
                        class="w-full block py-4 rounded-2xl font-bold text-white text-base bg-emerald-600 hover:bg-emerald-700 transition-all shadow-[0_4px_14px_0_rgba(5,150,105,0.39)] hover:shadow-[0_6px_20px_rgba(5,150,105,0.23)]">
                        @trans('Go to Dashboard')
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="text-stone-400 font-medium text-sm py-2 hover:text-red-500 transition-colors">
                            @trans('Switch account')
                        </button>
                    </form>
                </div>
            @else
                <form method="POST" action="{{ route('login') }}" class="space-y-8" id="loginForm">
                    @csrf

                    <!-- Hidden input to store full phone number -->
                    <input type="hidden" name="phone" id="full_phone">

                    <!-- Phone Input Group -->
                    <div class="space-y-4">
                        <div
                            class="relative group bg-white rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] ring-1 ring-stone-200 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-300 overflow-hidden">
                            <div class="flex items-center h-16">
                                <!-- Country Code Input -->
                                <div
                                    class="relative h-full flex items-center border-r border-stone-100 bg-stone-50/50 w-[5.5rem]">
                                    <input type="text" id="country_code" value="+961"
                                        class="w-full h-full text-center bg-transparent border-0 focus:ring-0 text-stone-700 font-bold text-lg p-0"
                                        placeholder="+961">
                                </div>

                                <!-- Phone Input -->
                                <input type="tel" id="phone_input" required autocomplete="tel" autofocus
                                    class="block w-full h-full px-5 text-xl font-bold text-stone-900 bg-transparent border-0 focus:ring-0 placeholder-stone-300 tracking-wide"
                                    placeholder="03 123 456">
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
                        @trans('Next')
                    </button>
                </form>
            @endauth
        </div>

        <!-- Footer Actions -->
        @guest
            <div class="mt-8 text-center space-y-4">
                <div class="flex justify-center gap-4 text-xs font-medium">
                    <a href="{{ route('register.buyer') }}" class="text-emerald-700 hover:underline">
                        @trans('Create Account')
                    </a>
                    <span class="text-stone-300">|</span>
                    <a href="{{ route('register.seller') }}" class="text-stone-500 hover:text-emerald-700 transition-colors">
                        @trans('Seller Access')
                    </a>
                </div>
            </div>

            <script>
                document.getElementById('loginForm').addEventListener('submit', function (e) {
                    const countryCode = document.getElementById('country_code').value.trim();
                    const phoneNumber = document.getElementById('phone_input').value.trim();

                    // Remove spaces for submission
                    const cleanPhone = phoneNumber.replace(/\s+/g, '');
                    const cleanCode = countryCode.replace(/\s+/g, '');

                    // Check if the phone number entered is the full admin number (+923001234567)
                    // If the user pasted the full number into the phone input, we should use that directly.
                    // Otherwise, combine code + number.

                    if (cleanPhone.startsWith('+')) {
                        document.getElementById('full_phone').value = cleanPhone;
                    } else {
                        document.getElementById('full_phone').value = cleanCode + cleanPhone;
                    }
                });

                // Input restriction: Only numbers and '+'
                document.getElementById('phone_input').addEventListener('input', function (e) {
                    this.value = this.value.replace(/[^0-9+\s]/g, '');
                });
            </script>
        @endguest

    </div>
@endsection