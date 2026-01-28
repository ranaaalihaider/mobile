@extends('layouts.app')

@section('content')
    <div class="flex flex-col min-h-[calc(100dvh-3.5rem)] bg-white px-6 pt-4 pb-4 relative">
        <!-- Back Button -->
        <a href="{{ route('login') }}"
            class="absolute top-4 left-4 p-2 bg-stone-50 rounded-full text-stone-400 hover:text-emerald-600 transition-colors z-10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
        </a>

        <!-- Header -->
        <div class="text-center space-y-1 mb-6 mt-8">
            <h1 class="text-xl font-bold text-emerald-900 tracking-tight">
                @trans('Become a Partner')
            </h1>
            <p class="text-stone-500 text-xs max-w-xs mx-auto">
                @trans('Start selling directly to customers')
            </p>
        </div>

        <!-- Form -->
        <div class="w-full max-w-md mx-auto">
            <form method="POST" action="{{ route('register.seller') }}" class="space-y-5" id="sellerRegisterForm">
                @csrf
                <input type="hidden" name="phone" id="full_phone">

                <!-- Personal Info Section -->
                <div class="space-y-3">
                    <div class="flex items-center gap-2 pb-1 border-b border-stone-100">
                        <div class="p-1 bg-emerald-100 rounded text-emerald-600">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-[10px] font-bold text-stone-900 uppercase tracking-widest">
                            @trans('Personal Information')
                        </h3>
                    </div>

                    <!-- Full Name -->
                    <div
                        class="relative group bg-white rounded-xl shadow-sm ring-1 ring-stone-200 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-300 overflow-hidden">
                        <div class="flex items-center h-12 px-4">
                            <input type="text" name="name" required autocomplete="name" placeholder="@trans('Full Name')"
                                class="block w-full h-full text-sm font-bold text-stone-900 bg-transparent border-0 focus:ring-0 placeholder-stone-400">
                        </div>
                    </div>

                    <!-- Phone Input Group -->
                    <div
                        class="relative group bg-white rounded-xl shadow-sm ring-1 ring-stone-200 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-300 overflow-hidden">
                        <div class="flex items-center h-12">
                            <!-- Country Code -->
                            <div
                                class="relative h-full flex items-center border-r border-stone-100 bg-stone-50/50 w-[4.5rem]">
                                <input type="text" id="country_code" value="+961"
                                    class="w-full h-full text-center bg-transparent border-0 focus:ring-0 text-stone-700 font-bold text-sm p-0"
                                    placeholder="+961">
                            </div>
                            <!-- Phone Input -->
                            <input type="tel" id="phone_input" required autocomplete="tel" placeholder="03 123 456"
                                class="block w-full h-full px-4 text-base font-bold text-stone-900 bg-transparent border-0 focus:ring-0 placeholder-stone-400">
                        </div>
                    </div>
                </div>

                <!-- Store Info Section -->
                <div class="space-y-3">
                    <div class="flex items-center gap-2 pb-1 border-b border-stone-100 mt-2">
                        <div class="p-1 bg-blue-100 rounded text-blue-600">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-[10px] font-bold text-stone-900 uppercase tracking-widest">
                            @trans('Store Details')
                        </h3>
                    </div>

                    <!-- Store Name -->
                    <div
                        class="relative group bg-white rounded-xl shadow-sm ring-1 ring-stone-200 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-300 overflow-hidden">
                        <div class="flex items-center h-12 px-4">
                            <span class="text-stone-400 mr-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                    </path>
                                </svg>
                            </span>
                            <input type="text" name="store_name" required placeholder="@trans('Store Name')"
                                class="block w-full h-full text-sm font-bold text-stone-900 bg-transparent border-0 focus:ring-0 placeholder-stone-400">
                        </div>
                    </div>

                    <!-- Store Tagline -->
                    <div
                        class="relative group bg-white rounded-xl shadow-sm ring-1 ring-stone-200 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-300 overflow-hidden">
                        <div class="flex items-center h-12 px-4">
                            <span class="text-stone-400 mr-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                    </path>
                                </svg>
                            </span>
                            <input type="text" name="store_tagline" placeholder="@trans('Tagline (Optional)')"
                                class="block w-full h-full text-sm font-bold text-stone-900 bg-transparent border-0 focus:ring-0 placeholder-stone-400">
                        </div>
                    </div>

                    <!-- Dropdowns Grid -->
                    <div class="grid grid-cols-1 gap-3">
                        <!-- Custom Category Dropdown -->
                        <div class="relative" x-data="{
                                        open: false,
                                        selected: '',
                                        label: '@trans('Select Category...')',
                                        select(id, name) {
                                            this.selected = id;
                                            this.label = name;
                                            this.open = false;

                                            // Toggle Custom Input
                                            if(id === 'other') {
                                                document.getElementById('custom_store_type_container').classList.remove('hidden');
                                                document.getElementById('custom_store_type').required = true;
                                            } else {
                                                document.getElementById('custom_store_type_container').classList.add('hidden');
                                                document.getElementById('custom_store_type').required = false;
                                            }
                                        }
                                    }">
                            <input type="hidden" name="store_type_id" width="w-full" x-model="selected" required>

                            <button type="button" @click="open = !open" @click.away="open = false"
                                class="relative w-full h-12 px-4 flex items-center justify-between text-left bg-white rounded-xl shadow-sm ring-1 ring-stone-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all duration-300">
                                <span class="text-sm font-bold truncate"
                                    :class="selected ? 'text-stone-900' : 'text-stone-400'" x-text="label"></span>
                                <svg class="w-4 h-4 text-stone-400 transition-transform duration-200"
                                    :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute z-50 w-full mt-1 bg-white border border-stone-100 rounded-xl shadow-xl max-h-60 overflow-y-auto"
                                style="display: none;">
                                <div class="py-1">
                                    @foreach($storeTypes as $type)
                                                @php
                                                    $name = $type->name;
                                                    if (empty($name)) {
                                                        try {
                                                            $translations = $type->getTranslations('name');
                                                            $name = $translations['en'] ?? reset($translations) ?? '';
                                                        } catch (\Exception $e) {
                                                            $name = $type->getAttribute('name') ?? '';
                                                        }
                                                    }
                                                    if (empty($name))
                                                        $name = 'Category ' . $type->id;
                                                @endphp
                                                <button type="button"
                                            @click="select('{{ $type->id }}', '{{ addslashes($name) }}')"
                                            class="w-full px-4 py-2.5 text-sm font-bold text-stone-700 text-left hover:bg-emerald-50 hover:text-emerald-700 transition-colors border-b border-stone-50 last:border-0">
                                            {{ $name }}
                                        </button>
                                    @endforeach
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Custom Language Dropdown -->

                    <!-- Pickup Location -->
                    <div
                        class="relative group bg-white rounded-xl shadow-sm ring-1 ring-stone-200 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-300 overflow-hidden">
                        <div class="flex items-center h-12 px-4">
                            <span class="text-stone-400 mr-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </span>
                            <input type="text" name="pickup_location" placeholder="@trans('City/Area (e.g. Beirut)')"
                                required
                                class="block w-full h-full text-sm font-bold text-stone-900 bg-transparent border-0 focus:ring-0 placeholder-stone-400">
                        </div>
                    </div>

                    <!-- Lat/Long -->
                    <div class="grid grid-cols-2 gap-3">
                        <div
                            class="relative group bg-white rounded-xl shadow-sm ring-1 ring-stone-200 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-300 overflow-hidden">
                            <div class="flex items-center h-12 px-4">
                                <span class="text-stone-300 text-[10px] font-bold mr-1">LAT</span>
                                <input type="text" name="latitude" placeholder="33.88" required
                                    class="block w-full h-full text-sm font-bold text-stone-900 bg-transparent border-0 focus:ring-0 placeholder-stone-400">
                            </div>
                        </div>
                        <div
                            class="relative group bg-white rounded-xl shadow-sm ring-1 ring-stone-200 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-300 overflow-hidden">
                            <div class="flex items-center h-12 px-4">
                                <span class="text-stone-300 text-[10px] font-bold mr-1">LNG</span>
                                <input type="text" name="longitude" placeholder="35.50" required
                                    class="block w-full h-full text-sm font-bold text-stone-900 bg-transparent border-0 focus:ring-0 placeholder-stone-400">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <button type="submit"
                    class="w-full flex justify-center py-3.5 rounded-xl text-base font-bold text-white bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] transition-all shadow-lg hover:shadow-xl mt-4">
                    @trans('Submit Application')
                </button>
            </form>

            <div class="mt-6 text-center pb-6 border-t border-stone-100 pt-4">
                <a href="{{ route('login') }}" class="font-medium text-emerald-700 text-xs hover:underline">
                    @trans('Already a partner? Log in')
                </a>
            </div>
        </div>

        <script>
            // Phone Concatenation
            document.getElementById('sellerRegisterForm').addEventListener('submit', function (e) {
                const countryCode = document.getElementById('country_code').value.trim();
                const phoneNumber = document.getElementById('phone_input').value.trim();
                const cleanPhone = phoneNumber.replace(/\s+/g, '');
                const cleanCode = countryCode.replace(/\s+/g, '');
                document.getElementById('full_phone').value = cleanCode + cleanPhone;
            });
        </script>
    </div>
@endsection