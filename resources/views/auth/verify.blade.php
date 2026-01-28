@extends('layouts.app')

@section('content')
    <style>
        /* Force disable scrolling globally for this page */
        html,
        body,
        #app,
        main {
            overflow: hidden !important;
            height: 100% !important;
            min-height: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
    </style>
    <div class="h-[100dvh] w-full flex flex-col items-center justify-center bg-stone-50 relative overflow-hidden">
        <!-- Back Button - Positioned approximately below the header (top-20 ~ 5rem/80px) -->
        <a href="{{ route('login') }}"
            class="absolute top-20 left-4 p-2 bg-transparent text-stone-400 hover:text-emerald-600 transition-colors z-50">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
        </a>

        <div
            class="w-full max-w-[320px] bg-white rounded-2xl shadow-xl p-5 border border-stone-100 text-center relative mt-4">
            <div class="mb-3 flex justify-center">
                <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>

            <h2 class="text-lg font-bold text-emerald-900 mb-0.5">@trans('Verify it\'s you')</h2>
            <p class="text-stone-500 text-[11px] mb-4 leading-tight">@trans('We sent a 4-digit code to') <br /><span
                    class="font-bold text-emerald-700">{{ $phone }}</span></p>

            <form method="POST" action="{{ route('verify') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="phone" value="{{ $phone }}">

                <div class="flex justify-center">
                    <input type="text" name="otp_code" id="otp_code"
                        class="block w-36 text-center text-xl font-bold tracking-[0.5em] py-2.5 bg-stone-50 border-2 border-stone-200 rounded-lg text-emerald-800 focus:ring-0 focus:border-emerald-500 focus:bg-white transition-all caret-emerald-500"
                        placeholder="••••" maxlength="4" inputmode="numeric" required autocomplete="one-time-code"
                        autofocus>
                </div>
                @error('otp_code')
                    <p class="text-red-500 text-[10px] font-medium">{{ $message }}</p>
                @enderror

                <button type="submit"
                    class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-xl shadow-lg text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all transform active:scale-95">
                    @trans('Verify')
                </button>
            </form>

            <div class="mt-4">
                <p class="text-[10px] text-stone-400">@trans('Didn\'t receive the code?')</p>
                <form method="POST" action="{{ route('login') }}" class="inline">
                    @csrf
                    <input type="hidden" name="phone" value="{{ $phone }}">
                    <button type="submit"
                        class="text-[11px] font-bold text-emerald-600 hover:text-emerald-700 mt-0.5">@trans('Resend Code')</button>
                </form>
            </div>
        </div>
    </div>
@endsection