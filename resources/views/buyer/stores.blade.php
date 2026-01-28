@extends('layouts.app')

@section('content')
    <!-- Sticky Header -->
    <!-- Sticky Header -->
    <header
        class="sticky top-[4.5rem] md:top-20 bg-white/95 backdrop-blur-md z-30 border-b border-stone-100/50 shadow-sm transition-all supports-[backdrop-filter]:bg-white/60">
        <div class="max-w-7xl mx-auto px-4 py-3 space-y-3">
            <div class="flex items-center gap-4">
                <a href="{{ route('buyer.home') }}"
                    class="p-2 -ml-2 text-stone-500 hover:text-emerald-700 bg-white/50 rounded-full hover:bg-emerald-50 transition-all active:scale-95 border border-transparent hover:border-emerald-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </a>
                <h1 class="text-lg font-bold text-stone-900 tracking-tight">{{ __('All Stores') }}</h1>
            </div>

            <!-- Search Bar -->
            <form action="{{ route('buyer.stores') }}" method="GET" class="relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="@trans('Search stores...')"
                    class="w-full bg-stone-100 border-none rounded-xl py-2.5 pl-10 pr-4 text-sm font-medium text-stone-900 placeholder-stone-400 focus:ring-2 focus:ring-emerald-500/20 focus:bg-white transition-all">
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-stone-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </form>
        </div>
    </header>

    <div class="p-4 space-y-4 pb-24 md:pb-8 max-w-7xl mx-auto min-h-[60vh]">
        
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6">
            @forelse($stores as $seller)
                <a href="{{ route('buyer.stores.show', $seller->id) }}" class="block group">
                    <div class="bg-white rounded-2xl p-3 shadow-sm border border-stone-100 hover:border-emerald-200 hover:shadow-md transition-all active:scale-[0.98] h-full flex flex-col">
                        <!-- Image -->
                        <div class="aspect-square w-full bg-stone-50 rounded-xl overflow-hidden mb-3 relative border border-stone-50">
                            @if($seller->sellerProfile->store_photo)
                                <img src="{{ asset('storage/' . $seller->sellerProfile->store_photo) }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-emerald-50 text-emerald-600 font-bold text-3xl">
                                    {{ substr($seller->sellerProfile->store_name, 0, 1) }}
                                </div>
                            @endif
                            
                            <!-- Verified Badge (Overlay) -->
                            <div class="absolute top-2 right-2 bg-white/90 backdrop-blur text-[10px] font-bold text-emerald-700 px-2 py-0.5 rounded-full shadow-sm border border-emerald-100 flex items-center gap-1">
                                <svg class="w-3 h-3 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                <span>@trans('Verified')</span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="flex-1 text-center">
                            <h2 class="text-base font-extrabold text-stone-900 truncate mb-1 group-hover:text-emerald-700 transition-colors">
                                {{ $seller->sellerProfile->store_name }}
                            </h2>
                            <p class="text-xs text-stone-500 font-medium truncate">
                                @php
                                    $typeName = 'General';
                                    if($seller->sellerProfile->storeType) {
                                        $type = $seller->sellerProfile->storeType;
                                        try {
                                            $translations = $type->getTranslations('name');
                                            $typeName = $translations['en'] ?? reset($translations) ?? '';
                                        } catch (\Exception $e) {
                                            $typeName = $type->getAttribute('name') ?? '';
                                        }
                                        if (empty($typeName)) $typeName = 'Category ' . $type->id;
                                    }
                                @endphp
                                {{ $typeName }}
                            </p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-16 text-center text-stone-400 bg-white rounded-2xl border-2 border-dashed border-stone-200">
                    <div class="bg-stone-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner">
                        <svg class="w-8 h-8 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-stone-700 mb-1">{{ __('No Stores Found') }}</h3>
                </div>
            @endforelse
        </div>
    </div>
@endsection