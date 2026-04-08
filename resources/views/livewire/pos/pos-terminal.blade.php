<div class="h-screen flex flex-col overflow-hidden bg-slate-200 dark:bg-slate-950 text-slate-800 dark:text-slate-200 font-sans antialiased select-none" 
     x-data="{ 
        openCart: false, 
        openSettings: @entangle('showSettings'),
        viewMode: @entangle('viewMode')
     }"
     style="--primary-color: {{ $primaryColor }}; --primary-hover: {{ $primaryColor }}CC;"
>
    <!-- 1. SLIM TOP HEADER (System & Navigation) -->
    <header class="h-14 bg-slate-900 text-white flex items-center justify-between px-4 z-50 flex-shrink-0 shadow-sm">
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2 cursor-pointer">
                <div class="w-8 h-8 bg-[var(--primary-color)] rounded items-center justify-center flex shadow-inner border border-white/10">
                    <x-heroicon-o-building-storefront class="w-5 h-5 text-white" />
                </div>
                <h1 class="text-lg font-bold tracking-tight uppercase"><span class="text-[var(--primary-color)]">Enter</span>POS</h1>
            </div>
            
            <div class="hidden sm:flex items-center gap-1 border-l border-white/10 pl-6 h-8">
                <a href="/admin" class="px-4 h-full flex items-center gap-2 hover:bg-white/10 rounded transition-colors text-sm font-semibold"><x-heroicon-o-home class="w-4 h-4 text-slate-400" /> {{ __('pos.dashboard') }}</a>
                <a href="/admin/shifts" class="px-4 h-full flex items-center gap-2 hover:bg-white/10 rounded transition-colors text-sm font-semibold"><x-heroicon-o-clock class="w-4 h-4 text-slate-400" /> {{ __('pos.shifts') }}</a>
                <a href="/admin/reports" class="px-4 h-full flex items-center gap-2 hover:bg-white/10 rounded transition-colors text-sm font-semibold"><x-heroicon-o-document-text class="w-4 h-4 text-slate-400" /> {{ __('pos.reports') }}</a>
            </div>
        </div>

        <div class="flex items-center gap-2 h-8">
            <button @click="openSettings = true" class="px-3 h-full flex items-center justify-center hover:bg-white/10 rounded transition-colors" title="{{ __('pos.system_settings') }}">
                <x-heroicon-o-cog-6-tooth class="w-5 h-5 text-slate-300" />
            </button>
            <form action="{{ route('filament.admin.auth.logout') }}" method="post" class="h-full">
                @csrf
                <button type="submit" class="px-3 h-full flex items-center justify-center hover:bg-white/10 hover:text-rose-400 rounded transition-colors" title="{{ __('pos.logout') }}">
                    <x-heroicon-o-arrow-right-on-rectangle class="w-5 h-5" />
                </button>
            </form>
            <div class="border-l border-white/10 pl-3 flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <div class="text-xs font-bold leading-tight">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] text-slate-400 uppercase tracking-widest">{{ __('pos.cashier') }}</div>
                </div>
                <div class="w-8 h-8 rounded bg-slate-700 border border-slate-600 overflow-hidden">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random&color=fff&size=64" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </header>

    <!-- 2. MAIN WORKSPACE (2-Column Flat Layout) -->
    <div class="flex-1 flex overflow-hidden w-full">
        
        <!-- LEFT COLUMN: Product Catalog (60-65% width) -->
        <main class="flex-1 flex flex-col bg-slate-100 dark:bg-slate-900 border-r border-slate-300 dark:border-slate-800 z-10 w-full lg:w-auto relative">
            
            <!-- Context Bar (Search & Categories) -->
            <div class="bg-white dark:bg-slate-950 p-3 border-b border-slate-300 dark:border-slate-800 flex flex-col sm:flex-row gap-3 flex-shrink-0">
                <div class="relative w-full sm:w-1/2 md:w-1/3">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="search" 
                        id="barcode-input" 
                        placeholder="{{ __('pos.search_placeholder') }}" 
                        class="w-full h-10 pl-9 pr-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 focus:border-[var(--primary-color)] focus:ring-1 focus:ring-[var(--primary-color)] rounded outline-none text-sm font-semibold transition-all shadow-sm placeholder:text-slate-400 focus:bg-white"
                        autocomplete="off"
                    >
                </div>
                
                <div class="flex-1 flex gap-2 overflow-x-auto no-scrollbar pb-1 sm:pb-0">
                    <button wire:click="$set('category_id', '')" @class(['h-10 px-4 rounded text-xs font-bold uppercase tracking-wider transition-colors border whitespace-nowrap', 'bg-[var(--primary-color)] border-[var(--primary-color)] text-white shadow-sm' => !$category_id, 'bg-white dark:bg-slate-900 border-slate-300 dark:border-slate-700 text-slate-600 hover:bg-slate-50' => $category_id])>{{ __('pos.all') }}</button>
                    @foreach($this->categories as $cat)
                        <button wire:click="$set('category_id', {{ $cat->id }})" @class(['h-10 px-4 rounded text-xs font-bold uppercase tracking-wider transition-colors border whitespace-nowrap', 'bg-[var(--primary-color)] border-[var(--primary-color)] text-white shadow-sm' => $category_id == $cat->id, 'bg-white dark:bg-slate-900 border-slate-300 dark:border-slate-700 text-slate-600 hover:bg-slate-50' => $category_id != $cat->id])>{{ $cat->name }}</button>
                    @endforeach
                    <div class="ml-auto flex items-center border-l border-slate-300 dark:border-slate-700 pl-2">
                         <button @click="viewMode = 'grid'" class="w-10 h-10 flex items-center justify-center rounded transition-colors" :class="viewMode === 'grid' ? 'bg-slate-200 dark:bg-slate-800 text-slate-900' : 'text-slate-400 hover:bg-slate-100'"><x-heroicon-s-squares-2x2 class="w-4 h-4" /></button>
                         <button @click="viewMode = 'list'" class="w-10 h-10 flex items-center justify-center rounded transition-colors" :class="viewMode === 'list' ? 'bg-slate-200 dark:bg-slate-800 text-slate-900' : 'text-slate-400 hover:bg-slate-100'"><x-heroicon-s-bars-3 class="w-4 h-4" /></button>
                    </div>
                </div>
            </div>

            <!-- Products Viewport -->
            <div class="flex-1 overflow-y-auto p-4 custom-scrollbar">
                @if($viewMode === 'grid')
                    <!-- Dense Tabular Grid -->
                    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 xl:grid-cols-6 gap-3">
                        @forelse($this->items as $item)
                            <div wire:click="addToCart({{ $item->id }})" class="bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded hover:border-[var(--primary-color)] hover:shadow-[0_0_0_1px_var(--primary-color)] cursor-pointer flex flex-col overflow-hidden active:bg-slate-50 transition-colors">
                                <div class="bg-slate-100 dark:bg-slate-800 h-24 sm:h-28 flex items-center justify-center relative border-b border-slate-200 dark:border-slate-800">
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <x-heroicon-o-photo class="w-8 h-8 text-slate-300" />
                                    @endif
                                    <div class="absolute top-0 left-0 bg-white/90 dark:bg-slate-900/90 text-[10px] font-bold px-1.5 py-0.5 border-b border-r border-slate-200 dark:border-slate-700 text-slate-500 uppercase">{{ $item->sku }}</div>
                                </div>
                                <div class="p-2 flex-1 flex flex-col">
                                    <h3 class="text-xs font-bold leading-tight text-slate-800 dark:text-slate-200 line-clamp-2">{{ $item->name }}</h3>
                                    <div class="mt-auto pt-2 flex items-end justify-between">
                                        <span class="text-sm font-black text-[var(--primary-color)]">Rp {{ number_format($item->selling_price, 0, ',', '.') }}</span>
                                        <span class="text-[9px] font-bold text-slate-400">{{ __('pos.stock') }}:{{ $item->stock ?? 0 }}</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-20 text-center opacity-50"><p class="text-xs font-bold uppercase">{{ __('pos.no_products') }}</p></div>
                        @endforelse
                    </div>
                @else
                    <!-- Dense List -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @forelse($this->items as $item)
                            <div wire:click="addToCart({{ $item->id }})" class="flex items-center bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded p-2 hover:border-[var(--primary-color)] hover:shadow-[0_0_0_1px_var(--primary-color)] cursor-pointer active:bg-slate-50 transition-colors">
                                <div class="w-12 h-12 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded mr-3 flex-shrink-0 relative overflow-hidden">
                                     @if($item->image) <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover">
                                     @else <div class="flex w-full h-full justify-center items-center"><x-heroicon-o-photo class="w-5 h-5 text-slate-300" /></div> @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 truncate">{{ $item->name }}</h3>
                                    <div class="text-[10px] font-bold text-slate-500 uppercase">{{ $item->sku }} | {{ $item->category?->name ?? 'None' }}</div>
                                </div>
                                <div class="text-right pl-3">
                                    <div class="text-sm font-black text-[var(--primary-color)]">Rp {{ number_format($item->selling_price, 0, ',', '.') }}</div>
                                    <div class="text-[10px] font-bold text-slate-400">{{ __('pos.stock') }}:{{ $item->stock ?? 0 }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-20 text-center opacity-50"><p class="text-xs font-bold uppercase">{{ __('pos.no_products') }}</p></div>
                        @endforelse
                    </div>
                @endif
            </div>

            <!-- Mobile Cart Toggle Button -->
            <button @click="openCart = !openCart" class="lg:hidden absolute bottom-4 right-4 h-14 px-6 bg-[var(--primary-color)] text-white rounded-full shadow-[0_4px_10px_rgba(0,0,0,0.3)] flex items-center justify-center gap-2 font-bold z-20 border border-white/20">
                <x-heroicon-o-shopping-bag class="w-6 h-6" /> {{ __('pos.view_ticket') }}
                @if(count($cart) > 0)
                    <span class="bg-rose-500 px-2 py-0.5 rounded text-xs ml-1">{{ count($cart) }}</span>
                @endif
            </button>
        </main>

        <!-- RIGHT COLUMN: Industrial Checkout Data (Fixed width on tablet/desktop) -->
        <aside 
            class="fixed lg:static inset-y-0 right-0 z-40 w-full sm:w-[400px] xl:w-[440px] flex flex-col bg-white dark:bg-slate-900 border-l border-slate-300 dark:border-slate-800 shadow-xl lg:shadow-none transition-transform duration-200 transform lg:translate-x-0"
            :class="openCart ? 'translate-x-0' : 'translate-x-full'"
        >
            <!-- Transaction Header -->
            <div class="h-14 border-b border-slate-300 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 flex items-center justify-between px-4 flex-shrink-0">
                <div class="flex items-center gap-3">
                    <button @click="openCart = false" class="lg:hidden p-2 text-slate-500"><x-heroicon-o-arrow-left class="w-5 h-5" /></button>
                    <div>
                        <h2 class="text-sm font-black text-slate-800 dark:text-white uppercase">{{ __('pos.invoice_ticket') }}</h2>
                        <div class="text-[10px] font-mono text-slate-500 font-bold uppercase">#TRX-{{ date('His') }}</div>
                    </div>
                </div>
                <button wire:click="reset(['cart', 'discount_code', 'appliedDiscounts'])" class="text-[10px] font-black uppercase text-rose-500 hover:text-rose-600 hover:bg-rose-50 px-2 py-1 rounded transition-colors">{{ __('pos.clear_all') }}</button>
            </div>

            <!-- Flat Table Header -->
            <div class="flex items-center text-[10px] font-black uppercase text-slate-400 px-4 py-2 border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 flex-shrink-0">
                <div class="flex-1">{{ __('pos.description') }}</div>
                <div class="w-24 text-center">{{ __('pos.qty') }}</div>
                <div class="w-24 text-right">{{ __('pos.amount') }}</div>
            </div>

            <!-- Seam-less Cart Item List -->
            <div class="flex-1 overflow-y-auto bg-white dark:bg-slate-950 custom-scrollbar relative">
                @forelse($cart as $idx => $item)
                    <div class="flex items-start px-4 py-3 border-b border-slate-100 dark:border-slate-800 group hover:bg-slate-50/50 dark:hover:bg-slate-900 transition-colors">
                        <!-- Description -->
                        <div class="flex-1 pr-3">
                            <h4 class="text-xs font-bold text-slate-800 dark:text-slate-200 leading-snug">{{ $item['name'] }}</h4>
                            <div class="text-[10px] text-slate-400 font-mono mt-0.5">@ {{ number_format($item['price'], 0, ',', '.') }}</div>
                        </div>
                        
                        <!-- Industrial Qty Control -->
                        <div class="w-24 flex items-center justify-center">
                            <div class="flex items-center bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded h-7 w-full overflow-hidden">
                                <button wire:click="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] - 1 }})" class="flex-1 h-full flex items-center justify-center text-slate-600 hover:bg-slate-200 font-black cursor-pointer select-none border-r border-slate-300">-</button>
                                <span class="w-8 text-center text-xs font-bold text-slate-900 dark:text-white">{{ $item['quantity'] }}</span>
                                <button wire:click="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] + 1 }})" class="flex-1 h-full flex items-center justify-center text-slate-600 hover:bg-slate-200 font-black cursor-pointer select-none border-l border-slate-300">+</button>
                            </div>
                        </div>

                        <!-- Subtotal & Delete -->
                        <div class="w-24 text-right flex flex-col justify-between items-end h-full min-h-[30px]">
                            <div class="text-sm font-black text-slate-800 dark:text-white">Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</div>
                            <button wire:click="removeFromCart({{ $item['id'] }})" class="text-[9px] font-bold text-rose-500 hover:underline uppercase opacity-0 group-hover:opacity-100 mt-1"><x-heroicon-o-trash class="w-3 h-3" /></button>
                        </div>
                    </div>
                @empty
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-300 dark:text-slate-700 select-none">
                        <x-heroicon-o-inbox class="w-16 h-16 mb-2 stroke-1" />
                        <span class="text-xs font-bold uppercase tracking-widest">{{ __('pos.register_empty') }}</span>
                        <span class="text-[10px] opacity-60 font-mono">{{ __('pos.scan_to_add') }}</span>
                    </div>
                @endforelse
            </div>

            <!-- Fixed Payment Section (Rigid & Dense) -->
            <div class="flex-shrink-0 bg-slate-50 dark:bg-slate-900 border-t border-slate-300 dark:border-slate-800 p-4 pt-3 flex flex-col gap-3">
                
                <!-- Calculation Block -->
                <div class="space-y-1">
                    <div class="flex justify-between text-xs text-slate-500 font-bold">
                        <span>{{ __('pos.subtotal') }}</span>
                        <span class="font-mono">Rp{{ number_format($this->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-500 font-bold">
                        <span>{{ __('pos.tax_vat') }}</span>
                        <span class="font-mono">Rp{{ number_format($this->tax_total, 0, ',', '.') }}</span>
                    </div>
                    @if($this->discountTotal > 0)
                        <div class="flex justify-between text-xs text-rose-500 font-bold border-b border-slate-200 border-dashed pb-1">
                            <span>{{ __('pos.discount') }}</span>
                            <span class="font-mono">-Rp{{ number_format($this->discountTotal, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>

                <div class="flex justify-between items-center py-1">
                    <span class="text-sm font-black uppercase text-slate-800 dark:text-slate-200 tracking-widest">{{ __('pos.total') }}</span>
                    <span class="text-3xl font-black text-[var(--primary-color)] font-mono leading-none tracking-tighter">Rp{{ number_format($this->payable_amount, 0, ',', '.') }}</span>
                </div>

                <!-- Input Controls -->
                <div class="flex gap-3">
                    <div class="w-2/5">
                        <label class="text-[9px] font-black uppercase text-slate-500 block mb-1">{{ __('pos.pay_method') }}</label>
                        <select wire:model="payment_method_id" class="w-full h-11 bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded pl-2 pr-6 text-xs font-bold focus:border-[var(--primary-color)] outline-none shadow-sm cursor-pointer">
                            <option value="">{{ __('pos.select') }}</option>
                            @foreach($this->paymentMethods as $pm) <option value="{{ $pm->id }}">{{ $pm->name }}</option> @endforeach
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="text-[9px] font-black uppercase text-[var(--primary-color)] block mb-1">{{ __('pos.cash_tendered') }}</label>
                        <input type="number" wire:model.live="paid_amount" placeholder="0" class="w-full h-11 bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded px-3 text-lg font-black text-slate-900 focus:border-[var(--primary-color)] outline-none shadow-sm text-right font-mono">
                    </div>
                </div>

                @if($this->change_amount > 0)
                <div class="flex justify-between items-center bg-emerald-50 border border-emerald-300 text-emerald-800 px-3 py-2 rounded">
                    <span class="text-[10px] font-black uppercase tracking-widest">{{ __('pos.change_return') }}</span>
                    <span class="text-xl font-black font-mono">Rp{{ number_format($this->change_amount, 0, ',', '.') }}</span>
                </div>
                @endif

                <!-- Firm Action Button -->
                <button 
                    wire:click="checkout"
                    class="w-full h-16 bg-[var(--primary-color)] hover:bg-[var(--primary-hover)] text-white rounded font-black uppercase tracking-widest flex items-center justify-center gap-2 active:bg-indigo-700 transition-all border border-transparent focus:outline-none focus:ring-4 focus:ring-[var(--primary-color)]/30 disabled:opacity-40 disabled:bg-slate-400 disabled:dark:bg-slate-800 disabled:cursor-not-allowed disabled:shadow-none shadow-xl relative"
                    @if(empty($cart) || empty($payment_method_id) || ((is_numeric($paid_amount) ? (float)$paid_amount : 0) < $this->payable_amount)) disabled @endif
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove class="text-lg">{{ __('pos.tender_sale') }}</span>
                    <span wire:loading class="text-sm">{{ __('pos.processing') }}</span>
                    <!-- Hidden F9 shortcut visual cue on small screens, visible on large -->
                    <span class="hidden sm:block absolute right-4 text-[10px] opacity-50 bg-black/20 px-2 py-0.5 rounded">F9</span>
                </button>
            </div>
        </aside>
    </div>

    <!-- Modals (Settings) -->
    <div x-show="openSettings" class="fixed inset-0 z-[100] bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" @click="openSettings = false" x-cloak x-transition.opacity>
        <div class="w-full max-w-sm bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded shadow-2xl p-6" @click.stop>
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-sm font-black uppercase tracking-widest">{{ __('pos.system_settings') }}</h3>
                <button @click="openSettings = false" class="text-slate-400 hover:text-slate-900"><x-heroicon-s-x-mark class="w-5 h-5" /></button>
            </div>
            
            <div class="space-y-6">
                <!-- Theme Select -->
                <div>
                    <label class="text-[10px] font-bold text-slate-500 block mb-2 uppercase">{{ __('pos.interface_color') }}</label>
                    <div class="flex gap-2">
                        @foreach(['#6366f1', '#10b981', '#f59e0b', '#0f172a'] as $color)
                            <button wire:click="$set('primaryColor', '{{ $color }}')" class="w-8 h-8 rounded border-2" style="background-color: {{ $color }}; border-color: {{ $primaryColor === $color ? '#94a3b8' : 'transparent' }};"></button>
                        @endforeach
                    </div>
                </div>
                
                <!-- Language Select -->
                <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                    <label class="text-[10px] font-bold text-slate-500 block mb-2 uppercase">{{ __('pos.language') }}</label>
                    <div class="flex gap-0 border border-slate-300 dark:border-slate-700 rounded overflow-hidden">
                        <button wire:click="$set('locale', 'id')" @class(['flex-1 py-1.5 text-xs font-bold transition-colors', 'bg-[var(--primary-color)] text-white' => $locale === 'id', 'bg-slate-100 dark:bg-slate-800 text-slate-600' => $locale !== 'id'])>Indonesia (ID)</button>
                        <button wire:click="$set('locale', 'en')" @class(['flex-1 py-1.5 text-xs font-bold transition-colors', 'bg-[var(--primary-color)] text-white' => $locale === 'en', 'bg-slate-100 dark:bg-slate-800 text-slate-600' => $locale !== 'en'])>English (EN)</button>
                    </div>
                </div>

                <!-- Audio Switch -->
                <div class="flex justify-between items-center border-t border-slate-200 dark:border-slate-800 pt-4">
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase">{{ __('pos.scanner_audio') }}</span>
                    <button wire:click="toggleAudio" @class(['w-10 h-6 rounded px-1 transition-colors flex items-center', 'bg-slate-300' => !$audioEnabled, 'bg-[var(--primary-color)]' => $audioEnabled])>
                        <div @class(['w-4 h-4 rounded bg-white shadow-sm transition-transform', 'translate-x-0' => !$audioEnabled, 'translate-x-4' => $audioEnabled])></div>
                    </button>
                </div>
                <!-- Shift Management inside settings -->
                <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                    <button 
                        wire:click="closeShift" 
                        wire:confirm="{{ __('pos.close_shift_confirm') }}"
                        class="w-full h-10 flex items-center justify-center gap-2 bg-rose-50 text-rose-600 hover:bg-rose-100 dark:bg-rose-900/20 dark:hover:bg-rose-900/40 rounded font-bold uppercase tracking-widest text-xs transition-colors"
                    >
                        <x-heroicon-s-lock-closed class="w-4 h-4" /> {{ __('pos.close_shift') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Start Shift Overlay -->
    @if(!$activeShift)
    <div class="fixed inset-0 z-[200] bg-slate-900/80 backdrop-blur-md flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-900 w-full max-w-md rounded-lg shadow-2xl p-8 border border-white/20 text-center relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-[var(--primary-color)]"></div>
            
            <div class="mx-auto w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mb-6">
                <x-heroicon-o-inbox-stack class="w-8 h-8 text-[var(--primary-color)]" />
            </div>
            
            <h2 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-widest mb-2">{{ __('pos.start_shift_title') }}</h2>
            <p class="text-sm font-bold text-slate-500 mb-8">{{ __('pos.start_shift_desc') }}</p>
            
            <div class="text-left bg-slate-50 dark:bg-slate-950 p-4 rounded border border-slate-200 dark:border-slate-800 mb-6">
                <label class="text-[10px] uppercase font-black tracking-widest text-slate-500 mb-2 block">{{ __('pos.starting_cash') }}</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold">Rp</span>
                    <input type="number" wire:model="starting_cash" wire:keydown.enter="startShift" placeholder="0" class="w-full h-14 pl-10 pr-4 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded text-xl font-mono focus:border-[var(--primary-color)] focus:outline-none transition-colors text-right shadow-sm">
                </div>
            </div>
            
            <button wire:click="startShift" class="w-full h-14 bg-[var(--primary-color)] hover:bg-[var(--primary-hover)] text-white rounded font-black uppercase tracking-widest transition-colors shadow-lg shadow-[var(--primary-color)]/20 active:scale-[0.98]">
                {{ __('pos.start_shift_button') }}
            </button>
        </div>
    </div>
    @endif

    <!-- Script Hooks -->
    <script>
        document.addEventListener('keydown', function(e) {
            if (e.key === 'F1') { e.preventDefault(); document.getElementById('barcode-input').focus(); }
            if (e.key === 'F9') { e.preventDefault(); @this.checkout(); }
            if (e.key === 'Escape') { @this.reset(['search', 'discount_code']); }
        });
        document.addEventListener('click', function(e) {
            if (!['INPUT', 'SELECT', 'TEXTAREA', 'BUTTON', 'A'].includes(e.target.tagName) && !e.target.closest('a')) {
                setTimeout(() => { const el = document.getElementById('barcode-input'); if(el) el.focus(); }, 100);
            }
        });
        
        window.addEventListener('print-receipt', event => {
            let trId = event.detail.transaction_id;
            let pUrl = `/print-invoice/${trId}`;
            window.open(pUrl, 'posReceiptWindow', 'width=600,height=800,scrollbars=yes');
        });
    </script>
</div>
