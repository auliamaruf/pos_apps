<x-filament-panels::page>
    <div 
        @class([
            'grid grid-cols-1 md:grid-cols-12 gap-6',
            'h-[calc(100vh-10rem)]' => true,
        ])
    >
        <!-- Left: Product List (8 columns) -->
        <div class="md:col-span-8 flex flex-col gap-4 overflow-hidden">
            <!-- Search and Filter -->
            <x-filament::section class="mb-0">
                <div class="flex gap-4">
                    <div class="flex-1">
                        <x-filament::input.wrapper prefix-icon="heroicon-m-magnifying-glass">
                            <x-filament::input
                                type="text"
                                placeholder="Search products..."
                                wire:model.live.debounce.300ms="search"
                            />
                        </x-filament::input.wrapper>
                    </div>
                    <div class="w-48">
                        <x-filament::input.wrapper>
                            <x-filament::input.select wire:model.live="category_id">
                                <option value="">All Categories</option>
                                @foreach($this->categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </div>
                </div>
            </x-filament::section>

            <!-- Products Grid -->
            <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 pb-4">
                    @forelse($this->items as $item)
                        <div 
                            wire:click="addToCart({{ $item->id }})"
                            class="bg-white dark:bg-gray-900 p-3 rounded-xl shadow-sm hover:shadow-md hover:ring-2 hover:ring-primary-500 cursor-pointer transition-all flex flex-col group h-full border border-gray-200 dark:border-gray-800"
                        >
                            <div class="aspect-square rounded-lg bg-gray-100 dark:bg-gray-800 mb-2 overflow-hidden relative border border-gray-100 dark:border-gray-700">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <x-heroicon-o-photo class="w-12 h-12" />
                                    </div>
                                @endif
                                
                                @if($item->stock <= $item->minimum_stock)
                                    <div class="absolute top-1 right-1 bg-danger-500 text-white text-[10px] px-1.5 py-0.5 rounded-full font-bold shadow-sm">
                                        Low Stock
                                    </div>
                                @endif
                            </div>
                            <h3 class="font-semibold text-sm line-clamp-2 min-h-[2.5rem] mb-1 group-hover:text-primary-600 transition-colors">
                                {{ $item->name }}
                            </h3>
                            <div class="flex justify-between items-center mt-auto">
                                <span class="text-[10px] text-gray-500 font-mono bg-gray-50 dark:bg-gray-800 px-1.5 py-0.5 rounded">{{ $item->sku }}</span>
                                <span class="font-bold text-primary-600 text-sm">Rp {{ number_format($item->selling_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-20 text-center flex flex-col items-center justify-center bg-gray-50/50 dark:bg-gray-900/50 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700">
                            <x-heroicon-o-archive-box-x-mark class="w-12 h-12 text-gray-300 mb-2" />
                            <p class="text-gray-500 italic">No products found.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Cart & Checkout (4 columns) -->
        <div class="md:col-span-4 flex flex-col h-full bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-800 overflow-hidden ring-1 ring-gray-950/5 dark:ring-white/10">
            <div class="p-4 border-b dark:border-gray-800 flex justify-between items-center bg-gray-50/80 dark:bg-gray-800/50 backdrop-blur-sm">
                <h2 class="text-lg font-bold flex items-center gap-2">
                    <x-heroicon-o-shopping-cart class="w-5 h-5 text-primary-500" />
                    Current Order
                </h2>
                <div class="flex items-center gap-3">
                    <div class="text-xs text-secondary-500 font-medium bg-secondary-50 dark:bg-secondary-900/20 px-2 py-1 rounded-full">
                        {{ count($cart) }} Items
                    </div>
                    @if(count($cart) > 0)
                        <button 
                            wire:click="clearCart"
                            wire:confirm="Are you sure you want to clear the cart?"
                            class="text-xs text-danger-500 hover:text-danger-600 font-bold hover:underline transition-all"
                        >
                            Clear
                        </button>
                    @endif
                </div>
            </div>

            <!-- Cart Items -->
            <div class="flex-1 overflow-y-auto p-4 flex flex-col gap-3 custom-scrollbar">
                @forelse($cart as $item)
                    <div class="flex gap-3 p-3 bg-gray-50 dark:bg-gray-800/50 rounded-xl relative group border border-gray-100 dark:border-gray-800 hover:border-primary-100 dark:hover:border-primary-900/50 transition-all hover:shadow-sm">
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-sm truncate pr-6">{{ $item['name'] }}</h4>
                            <div class="text-xs text-gray-500 flex justify-between mt-1">
                                <span>{{ number_format($item['price'], 0, ',', '.') }} x {{ $item['quantity'] }}</span>
                                <span class="font-bold text-gray-700 dark:text-gray-300">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center gap-3 mt-2">
                                <button
                                    wire:click="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] - 1 }})"
                                    class="p-1 rounded-lg bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 transition-all active:scale-95"
                                >
                                    <x-heroicon-m-minus class="w-3 h-3" />
                                </button>
                                <span class="text-sm font-black w-6 text-center text-primary-600">{{ $item['quantity'] }}</span>
                                <button
                                    wire:click="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] + 1 }})"
                                    class="p-1 rounded-lg bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 transition-all active:scale-95"
                                >
                                    <x-heroicon-m-plus class="w-3 h-3" />
                                </button>
                            </div>
                        </div>
                        <button
                            wire:click="removeFromCart({{ $item['id'] }})"
                            class="absolute top-2 right-2 text-gray-300 hover:text-danger-500 transition-colors"
                        >
                            <x-heroicon-o-x-circle class="w-5 h-5" />
                        </button>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-20 text-gray-400 opacity-50">
                        <x-heroicon-o-shopping-bag class="w-16 h-16 mb-4" />
                        <p class="text-sm text-center">Scan items or select products<br>from the grid</p>
                    </div>
                @endforelse
            </div>

            <!-- Summary & Checkout -->
            <div class="p-6 bg-gray-50 dark:bg-gray-800/80 border-t dark:border-gray-800 space-y-4 backdrop-blur-sm">
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-gray-500">
                        <span>Subtotal</span>
                        <span class="font-medium">Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-500">
                        <span>Tax</span>
                        <span class="font-medium">Rp {{ number_format($this->tax_total, 0, ',', '.') }}</span>
                    </div>
                    @if($this->discountTotal > 0)
                        <div class="flex justify-between text-danger-500 font-bold bg-danger-50 dark:bg-danger-900/10 px-2 py-1 rounded-lg">
                            <span>Diskon</span>
                            <span>- Rp {{ number_format($this->discountTotal, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between items-center pt-2 border-t dark:border-gray-700">
                        <span class="text-base font-bold">Total Pay</span>
                        <span class="text-2xl font-black text-primary-600 tracking-tight">Rp {{ number_format($this->payable_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="grid grid-cols-1 gap-3">
                        <x-filament::input.wrapper>
                            <x-filament::input.select wire:model="customer_id" class="font-medium">
                                <option value="">Guest Customer</option>
                                @foreach($this->customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                                @endforeach
                            </x-filament::input.select>
                        </x-filament::input.wrapper>

                        <x-filament::input.wrapper>
                            <x-filament::input.select wire:model="payment_method_id" class="font-medium">
                                <option value="">Select Payment Method</option>
                                @foreach($this->paymentMethods as $method)
                                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                                @endforeach
                            </x-filament::input.select>
                        </x-filament::input.wrapper>

                        <div class="flex gap-2">
                            <x-filament::input.wrapper class="flex-1">
                                <x-filament::input
                                    type="text"
                                    placeholder="Enter Promo Code"
                                    wire:model="discount_code"
                                    wire:keydown.enter="applyDiscount"
                                />
                            </x-filament::input.wrapper>
                            <x-filament::button wire:click="applyDiscount" color="gray" outline>
                                Apply
                            </x-filament::button>
                        </div>

                        @if(count($appliedDiscounts) > 0)
                            <div class="flex flex-wrap gap-2 pt-1">
                                @foreach($appliedDiscounts as $discount)
                                    <div class="inline-flex items-center gap-1.5 px-2 py-1 bg-success-50 dark:bg-success-900/20 text-success-700 dark:text-success-400 text-[10px] font-bold rounded-lg border border-success-100 dark:border-success-800 animate-in fade-in zoom-in duration-300">
                                        <x-heroicon-m-ticket class="w-3 h-3" />
                                        <span>{{ $discount['name'] }}</span>
                                        <button wire:click="removeDiscount({{ $discount['id'] }})" class="hover:text-danger-500 transition-colors">
                                            <x-heroicon-m-x-mark class="w-3 h-3" />
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="flex flex-col gap-1.5">
                            <x-filament::input.wrapper prefix="Rp" class="shadow-sm">
                                <x-filament::input
                                    type="number"
                                    wire:model.live="paid_amount"
                                    placeholder="0"
                                    class="font-bold text-lg"
                                />
                            </x-filament::input.wrapper>
                            @if($this->payable_amount > 0)
                                <button 
                                    wire:click="selectQuickPaidAmount({{ $this->payable_amount }})"
                                    class="text-[10px] text-primary-600 dark:text-primary-400 font-black uppercase hover:underline text-left px-1"
                                >
                                    Bayar Pas ({{ number_format($this->payable_amount, 0, ',', '.') }})
                                </button>
                            @endif
                        </div>
                        <div class="bg-primary-50 dark:bg-primary-900/30 rounded-xl flex flex-col justify-center px-4 border border-primary-100 dark:border-primary-800 shadow-inner group">
                            <span class="text-[10px] uppercase font-black text-primary-500 mb-0.5">Kembalian</span>
                            <span class="text-base font-black text-primary-700 dark:text-primary-300 group-hover:scale-105 transition-transform">Rp {{ number_format($this->change_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <x-filament::button
                        wire:click="checkout"
                        size="xl"
                        class="w-full shadow-lg shadow-primary-500/30 font-black text-lg py-4 transition-all hover:scale-[1.02] active:scale-95"
                        :disabled="empty($cart) || empty($payment_method_id)"
                    >
                        COMPLETE TRANSACTION
                    </x-filament::button>
                </div>
            </div>
        </div>
    </div>

    <x-filament::modal id="pdf-preview-modal" width="4xl" :close-by-clicking-away="false">
        <x-slot name="heading">
            🧾 Invoice Preview
        </x-slot>

        @if($transactionIdForModal)
            <div class="h-[600px] w-full overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700 shadow-inner bg-gray-100 dark:bg-gray-800">
                <iframe 
                    src="{{ route('print-invoice', ['transaction' => $transactionIdForModal]) }}" 
                    class="w-full h-full border-0"
                ></iframe>
            </div>
        @endif

        <x-slot name="footer">
            <div class="flex justify-end gap-3">
                <x-filament::button 
                    color="gray" 
                    x-on:click="close"
                >
                    Tutup
                </x-filament::button>
            </div>
        </x-slot>
    </x-filament::modal>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(156, 163, 175, 0.3);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(156, 163, 175, 0.5);
        }
    </style>
</x-filament-panels::page>
