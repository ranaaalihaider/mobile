@extends('layouts.app')

@section('content')
    <style>
        /* Lock global scroll to prevent page-level scrolling */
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

    <div class="h-[100dvh] bg-stone-50 flex flex-col relative w-full">
        <!-- Sticky Header with extra top spacing -->
        <!-- Adjusted pt-12 and pb-2 for ultra-tight spacing -->
        <div class="flex-none bg-stone-50/95 backdrop-blur-sm px-6 pt-12 pb-2 border-b border-stone-200/50 shadow-sm z-30">
            <h1 class="text-xl font-bold text-stone-900">@trans('My Orders')</h1>
        </div>

        <!-- Scrollable Content Area -->
        <!-- calc(100% - 80px) provides space for the bottom nav bar -->
        <div class="flex-1 overflow-y-auto px-4 py-6 custom-scrollbar pb-24">
            @if($orders->count() > 0)
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div
                            class="bg-white rounded-2xl p-5 shadow-sm border border-stone-100 relative overflow-hidden group hover:shadow-md transition-all">
                            <!-- Header: Order #, Status, Date -->
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <h3 class="font-bold text-emerald-900 text-lg">
                                            #{{ $order->order_number }}
                                        </h3>
                                        <span class="text-[10px] text-stone-400 font-medium px-2 py-0.5 bg-stone-100 rounded-full">
                                            {{ $order->created_at->format('M d, Y') }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-stone-500 font-medium flex items-center gap-1">
                                        <span>@trans('From'):</span>
                                        <span class="text-emerald-700 font-bold truncate max-w-[150px]">
                                            {{ $order->product->seller->sellerProfile->store_name ?? $order->product->seller->name }}
                                        </span>
                                    </div>
                                </div>

                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                                        'accepted' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'rejected' => 'bg-red-100 text-red-800 border-red-200',
                                        'handed_to_courier' => 'bg-purple-100 text-purple-800 border-purple-200',
                                        'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    ];
                                    $class = $statusClasses[$order->status] ?? 'bg-stone-100 text-stone-800 border-stone-200';
                                    $statusLabel = ucfirst(str_replace('_', ' ', $order->status));
                                @endphp
                                <span
                                    class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide rounded-lg border {{ $class }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            <!-- Product & Total -->
                            <div class="flex justify-between items-center py-3 border-t border-dashed border-stone-100">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-lg bg-stone-100 flex items-center justify-center text-stone-400 flex-shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-stone-800 line-clamp-1 title-font">
                                            {{ $order->product->name }}
                                        </p>
                                        <p class="text-xs text-stone-500">
                                            Qty: <span class="font-bold text-stone-700">{{ $order->quantity }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-stone-400 mb-0.5">@trans('Total')</p>
                                    <p class="text-lg font-bold text-emerald-700 leading-none">
                                        ${{ number_format($order->total_price, 2) }}
                                    </p>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="grid grid-cols-2 gap-3 mt-3">
                                <a href="{{ route('buyer.orders.show', $order) }}"
                                    class="col-span-1 flex items-center justify-center py-2.5 px-4 bg-stone-50 text-stone-600 rounded-xl text-xs font-bold hover:bg-stone-100 transition-colors group-hover:bg-emerald-50 group-hover:text-emerald-700">
                                    @trans('View Details')
                                </a>
                                @if($order->status === 'completed')
                                    @if(!$order->review)
                                        <a href="{{ route('buyer.reviews.create', $order) }}"
                                            class="col-span-1 flex items-center justify-center py-2.5 px-4 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-700 shadow-sm transition-all hover:shadow-emerald-200">
                                            @trans('Write Review')
                                        </a>
                                    @else
                                        <a href="{{ route('buyer.reviews.edit', $order->review) }}"
                                            class="col-span-1 flex items-center justify-center py-2.5 px-4 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-xl text-xs font-bold hover:bg-emerald-100 transition-colors">
                                            @trans('Edit Review')
                                        </a>
                                    @endif
                                @else
                                    <button disabled
                                        class="col-span-1 py-2.5 px-4 bg-stone-50 text-stone-300 rounded-xl text-xs font-bold cursor-not-allowed">
                                        @trans('Review')
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="h-full flex flex-col items-center justify-center text-center -mt-20">
                    <div
                        class="w-24 h-24 bg-stone-100 rounded-full flex items-center justify-center mb-6 shadow-inner relative">
                        <svg class="w-10 h-10 text-stone-300 transform -rotate-12" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <div class="absolute -bottom-1 -right-1 bg-white p-1.5 rounded-full shadow-sm">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-stone-800 mb-2">@trans('No orders yet')</h3>
                    <p class="text-sm text-stone-500 max-w-xs mx-auto mb-8 leading-relaxed">
                        @trans('Looks like you haven\'t made your choice yet. Explore our stores and find something amazing!')
                    </p>
                    <a href="{{ route('buyer.stores') }}"
                        class="inline-flex items-center justify-center px-8 py-3.5 bg-emerald-600 text-white rounded-xl text-sm font-bold hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all transform active:scale-95">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        @trans('Browse Stores')
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection