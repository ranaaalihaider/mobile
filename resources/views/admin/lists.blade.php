@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-stone-50 pb-24 md:pb-6 pt-4 md:pt-6">

        <!-- Sticky Header -->
        <div class="max-w-7xl mx-auto px-4 md:px-6 mb-6">
            <div class="sticky top-20 md:top-24 z-30 bg-stone-50/95 backdrop-blur-sm py-4 -mx-4 px-4 sm:mx-0 sm:px-0 border-b border-stone-200/50 sm:border-none flex items-center justify-between transition-all">
                <div>
                    <h1 class="text-2xl font-bold text-stone-900">@trans('Manage Lists')</h1>
                    <p class="text-sm text-stone-500 mt-1">@trans('Configuration & Categories')</p>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-2">

                <!-- Product Categories -->
                <div class="bg-white rounded-2xl shadow-sm border border-stone-100 flex flex-col h-full">
                    <div class="p-6 border-b border-stone-50">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-stone-900">@trans('Product Categories')</h2>
                                    <p class="text-xs text-stone-500">@trans('Define types of products sellers can list')</p>
                                </div>
                            </div>
                            <span class="bg-stone-100 text-stone-600 px-3 py-1 rounded-full text-xs font-bold">
                                {{ $productTypes->count() }}
                            </span>
                        </div>
                        
                        <a href="{{ route('admin.product-types.index') }}" class="flex items-center justify-center gap-2 w-full bg-stone-900 hover:bg-stone-800 text-white font-bold py-2.5 rounded-xl transition-all shadow-sm active:scale-[0.98]">
                            @trans('Manage Categories')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>

                    <div class="flex-1 p-2 bg-stone-50/50">
                        <div class="space-y-2 max-h-[300px] overflow-y-auto pr-1 p-2 custom-scrollbar">
                            @forelse($productTypes as $type)
                                <div class="group flex items-center justify-between p-3 bg-white rounded-xl border border-stone-100 shadow-sm hover:border-purple-200 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-stone-100 text-stone-500 font-bold flex items-center justify-center text-xs group-hover:bg-purple-100 group-hover:text-purple-600 transition-colors">
                                            {{ substr($type->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-sm text-stone-900">{{ $type->name }}</p>
                                            <p class="text-[10px] text-stone-400 font-medium">{{ $type->products_count ?? 0 }} products</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <div class="w-12 h-12 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                        <svg class="w-6 h-6 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </div>
                                    <p class="text-sm text-stone-500">@trans('No categories found')</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Store Types -->
                <div class="bg-white rounded-2xl shadow-sm border border-stone-100 flex flex-col h-full">
                    <div class="p-6 border-b border-stone-50">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-stone-900">@trans('Store Types')</h2>
                                    <p class="text-xs text-stone-500">@trans('Classify sellers by business type')</p>
                                </div>
                            </div>
                            <span class="bg-stone-100 text-stone-600 px-3 py-1 rounded-full text-xs font-bold">
                                {{ $storeTypes->count() }}
                            </span>
                        </div>

                        <a href="{{ route('admin.store-types.index') }}" class="flex items-center justify-center gap-2 w-full bg-stone-900 hover:bg-stone-800 text-white font-bold py-2.5 rounded-xl transition-all shadow-sm active:scale-[0.98]">
                            @trans('Manage Types')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>

                    <div class="flex-1 p-2 bg-stone-50/50">
                        <div class="space-y-2 max-h-[300px] overflow-y-auto pr-1 p-2 custom-scrollbar">
                            @forelse($storeTypes as $type)
                                <div class="group flex items-center justify-between p-3 bg-white rounded-xl border border-stone-100 shadow-sm hover:border-blue-200 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-stone-100 text-stone-500 font-bold flex items-center justify-center text-xs group-hover:bg-blue-100 group-hover:text-blue-600 transition-colors">
                                            {{ substr($type->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-sm text-stone-900">{{ $type->name }}</p>
                                            <p class="text-[10px] text-stone-400 font-medium">{{ $type->seller_profiles_count ?? 0 }} stores</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <div class="w-12 h-12 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                        <svg class="w-6 h-6 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </div>
                                    <p class="text-sm text-stone-500">@trans('No types found')</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection