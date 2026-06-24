<x-app-layout>
    <x-slot name="title">F&B Operations</x-slot>

    <!-- Top Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- 1. Kitchen Order Board (Left Column, takes 2 spaces) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <h2 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                    <span>Kitchen Active Orders</span>
                    <span class="text-xs px-2.5 py-1 rounded-full bg-teal-500/10 text-teal-400 border border-teal-500/20 font-bold tracking-wide">
                        {{ $pendingOrders->count() }} active
                    </span>
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse ($pendingOrders as $order)
                        <div class="p-5 rounded-xl bg-slate-950/40 border border-slate-850 space-y-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-lg font-bold text-slate-200">Room {{ $order->room->room_number }}</p>
                                    <p class="text-xs text-slate-400">Guest: <strong class="text-slate-300">{{ $order->booking->guest->name }}</strong></p>
                                </div>
                                @php
                                    $badgeColor = match($order->status) {
                                        'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20 animate-pulse',
                                        'accepted' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                        'processing' => 'bg-violet-500/10 text-violet-400 border border-violet-500/20',
                                        'delivered' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                        'cancelled' => 'bg-slate-800 text-slate-500 border border-slate-700',
                                        default => 'bg-slate-800 text-slate-400',
                                    };
                                    $displayStatus = match($order->status) {
                                        'pending' => 'Baru',
                                        'accepted' => 'Terima',
                                        'processing' => 'Proses',
                                        'delivered' => 'Delivery',
                                        'cancelled' => 'Batal',
                                        default => $order->status,
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 text-[10px] rounded font-bold uppercase tracking-wider {{ $badgeColor }}">
                                    {{ $displayStatus }}
                                </span>
                            </div>

                            <!-- Order Items list -->
                            <div class="p-3 bg-slate-950/50 border border-slate-855 rounded-xl space-y-2 text-xs">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5 border-b border-slate-800/60 pb-1">Items Ordered</p>
                                @foreach ($order->items as $item)
                                    <div class="flex justify-between items-center text-slate-200">
                                        <span>{{ $item->menu->name }}</span>
                                        <span class="font-semibold text-teal-400">x{{ $item->qty }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Footer Actions -->
                            <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-800/40">
                                <span class="font-semibold text-slate-300">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                
                                <div class="flex gap-1.5">
                                    @if ($order->status === 'pending')
                                        <form method="POST" action="{{ route('fb.orders.update', $order->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="accepted">
                                            <button type="submit" class="bg-blue-500 hover:bg-blue-400 text-slate-950 font-bold px-3 py-1.5 rounded-lg transition text-[11px]">
                                                Terima
                                            </button>
                                        </form>
                                    @elseif ($order->status === 'accepted')
                                        <form method="POST" action="{{ route('fb.orders.update', $order->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="processing">
                                            <button type="submit" class="bg-violet-500 hover:bg-violet-400 text-slate-950 font-bold px-3 py-1.5 rounded-lg transition text-[11px]">
                                                Proses
                                            </button>
                                        </form>
                                    @elseif ($order->status === 'processing')
                                        <form method="POST" action="{{ route('fb.orders.update', $order->id) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="delivered">
                                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold px-3 py-1.5 rounded-lg transition text-[11px]">
                                                Delivery
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('fb.orders.update', $order->id) }}">
                                        @csrf
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-rose-450 border border-slate-750 px-3 py-1.5 rounded-lg font-medium transition text-[11px]">
                                            Batal
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="col-span-2 text-sm text-slate-400 text-center py-12">No active F&B orders currently.</p>
                    @endforelse
                </div>
            </div>

            <!-- F&B Order History -->
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <h2 class="text-xl font-bold text-slate-100 mb-4">Hari Ini (Purchases & History)</h2>
                
                <div class="grid grid-cols-3 gap-4 mb-6 text-center text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-950/40 border border-slate-850">
                        <p class="text-slate-400 font-medium">Hari Ini</p>
                        <p class="text-lg font-bold text-teal-400 mt-1">{{ $todayOrdersCount }} Order</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-950/40 border border-slate-850">
                        <p class="text-slate-400 font-medium">Selesai</p>
                        <p class="text-lg font-bold text-emerald-400 mt-1">{{ $todayCompletedCount }} Kirim</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-950/40 border border-slate-850">
                        <p class="text-slate-400 font-medium">Pendapatan</p>
                        <p class="text-sm font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-emerald-400 mt-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="space-y-3 max-h-[30rem] overflow-y-auto pr-1">
                    @forelse ($orderHistory as $hist)
                        <div class="p-3.5 rounded-xl bg-slate-950/20 border border-slate-800/80 text-xs flex justify-between items-center">
                            <div>
                                <p class="font-bold text-slate-200">Room {{ $hist->room->room_number }}</p>
                                <p class="text-slate-400">Total: <span class="font-semibold text-slate-300">Rp {{ number_format($hist->total_price, 0, ',', '.') }}</span></p>
                                <p class="text-[10px] text-slate-500 mt-1">Processed: {{ $hist->updated_at->diffForHumans() }}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded font-bold uppercase tracking-wider text-[9px] {{ $hist->status === 'delivered' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-slate-800 text-slate-500' }}">
                                {{ $hist->status }}
                            </span>
                        </div>
                    @empty
                        <p class="text-slate-400 text-center py-6">No order logs yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- 2. Menu Catalog CRUD (Right Column) -->
        <div class="space-y-6">
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-slate-100">F&B Menu Catalog</h2>
                    <button onclick="openAddMenuModal()" class="text-xs bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold px-3 py-1.5 rounded-lg transition">
                        Add Menu
                    </button>
                </div>

                <div class="space-y-3 max-h-[35rem] overflow-y-auto pr-1">
                    @foreach ($menus as $menu)
                        <div class="p-4 rounded-xl bg-slate-950/40 border border-slate-850 flex items-center justify-between">
                            <div>
                                <p class="font-bold text-slate-200">{{ $menu->name }}</p>
                                <p class="text-xs text-teal-400 font-semibold mt-0.5">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                <span class="text-[9px] px-1.5 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-400 uppercase font-semibold tracking-wider mt-1.5 inline-block">
                                    {{ $menu->category }}
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button onclick="openEditMenuModal('{{ $menu->id }}', '{{ $menu->name }}', '{{ $menu->price }}', '{{ $menu->category }}')" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 px-2.5 py-1.5 rounded-lg border border-slate-700 transition">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('fb.menus.destroy', $menu->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this menu item?')" class="text-xs bg-rose-500/10 border border-rose-500/20 text-rose-400 px-2.5 py-1.5 rounded-lg transition hover:bg-rose-500 hover:text-slate-950">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Add Menu Modal -->
    <div id="addMenuModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeAddMenuModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-8 shadow-2xl z-10 mx-4">
            <h3 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                <span>Add F&B Menu Item</span>
                <button onclick="closeAddMenuModal()" class="text-slate-400 hover:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </h3>

            <form method="POST" action="{{ route('fb.menus.store') }}" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Item Name</label>
                    <input type="text" name="name" required placeholder="e.g. Mie Goreng Seafood" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Price (IDR)</label>
                    <input type="number" name="price" required placeholder="e.g. 20000" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Category</label>
                    <select name="category" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                        <option value="food">Food</option>
                        <option value="beverage">Beverage</option>
                    </select>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-slate-800 mt-6">
                    <button type="button" onclick="closeAddMenuModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-medium transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold rounded-xl transition">
                        Save Menu Item
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Menu Modal -->
    <div id="editMenuModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeEditMenuModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-8 shadow-2xl z-10 mx-4">
            <h3 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                <span>Edit F&B Menu Item</span>
                <button onclick="closeEditMenuModal()" class="text-slate-400 hover:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </h3>

            <form id="editMenuForm" method="POST" action="" class="space-y-4 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Item Name</label>
                    <input type="text" name="name" id="editMenuName" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Price (IDR)</label>
                    <input type="number" name="price" id="editMenuPrice" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Category</label>
                    <select name="category" id="editMenuCategory" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                        <option value="food">Food</option>
                        <option value="beverage">Beverage</option>
                    </select>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-slate-800 mt-6">
                    <button type="button" onclick="closeEditMenuModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-medium transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold rounded-xl transition">
                        Update Item
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JS helpers -->
    <script>
        function openAddMenuModal() {
            document.getElementById('addMenuModal').classList.remove('hidden');
        }
        function closeAddMenuModal() {
            document.getElementById('addMenuModal').classList.add('hidden');
        }

        function openEditMenuModal(id, name, price, category) {
            document.getElementById('editMenuForm').action = '/fb/menus/' + id;
            document.getElementById('editMenuName').value = name;
            document.getElementById('editMenuPrice').value = price;
            document.getElementById('editMenuCategory').value = category;
            document.getElementById('editMenuModal').classList.remove('hidden');
        }
        function closeEditMenuModal() {
            document.getElementById('editMenuModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
