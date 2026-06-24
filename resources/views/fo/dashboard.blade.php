<x-app-layout>
    <x-slot name="title">Front Office Dashboard</x-slot>

    <!-- Header Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
        <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
            <p class="text-sm font-medium text-slate-400">Available Rooms</p>
            <p class="text-3xl font-bold text-emerald-400 mt-1">{{ $rooms->where('status', 'available')->count() }}</p>f
        </div>
        <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
            <p class="text-sm font-medium text-slate-400">Reserved Rooms</p>
            <p class="text-3xl font-bold text-amber-400 mt-1">{{ $rooms->where('status', 'reserved')->count() }}</p>
        </div>
        <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
            <p class="text-sm font-medium text-slate-400">Occupied Rooms</p>
            <p class="text-3xl font-bold text-blue-400 mt-1">{{ $rooms->where('status', 'occupied')->count() }}</p>
        </div>
        <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
            <p class="text-sm font-medium text-slate-400">Dirty / Cleaning</p>
            <p class="text-3xl font-bold text-rose-400 mt-1">{{ $rooms->whereIn('status', ['dirty', 'cleaning'])->count() }}</p>
        </div>
    </div>

    <!-- Quick Actions & Room Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Room Status Grid (Left 2 Columns) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-slate-100">Room Status Grid</h2>
                    <div class="flex flex-wrap gap-2 text-xs">
                        <span class="px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 font-medium">Available</span>
                        <span class="px-2.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-medium">Reserved</span>
                        <span class="px-2.5 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 font-medium">Occupied</span>
                        <span class="px-2.5 py-1 rounded-full bg-rose-500/10 border border-rose-500/20 text-rose-400 font-medium">Dirty</span>
                        <span class="px-2.5 py-1 rounded-full bg-violet-500/10 border border-violet-500/20 text-violet-400 font-medium">Cleaning</span>
                        <span class="px-2.5 py-1 rounded-full bg-slate-500/10 border border-slate-800 text-slate-400 font-medium">Maintenance</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach ($rooms as $room)
                        @php
                            $statusColors = match($room->status) {
                                'available' => 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400 shadow-emerald-500/5',
                                'reserved' => 'bg-amber-500/10 border-amber-500/30 text-amber-400 shadow-amber-500/5',
                                'occupied' => 'bg-blue-500/10 border-blue-500/30 text-blue-400 shadow-blue-500/5',
                                'dirty' => 'bg-rose-500/10 border-rose-500/30 text-rose-400 shadow-rose-500/5',
                                'cleaning' => 'bg-violet-500/10 border-violet-500/30 text-violet-400 shadow-violet-500/5',
                                'maintenance' => 'bg-slate-900 border-slate-800 text-slate-400',
                                default => 'bg-slate-900 border-slate-800 text-slate-400',
                            };
                        @endphp
                        <div class="p-4 rounded-xl border flex flex-col justify-between h-36 transition hover:scale-[1.02] {{ $statusColors }}">
                            <div class="flex justify-between items-start">
                                <span class="text-xl font-bold tracking-wide">{{ $room->room_number }}</span>
                                <span class="text-xs px-2 py-0.5 rounded bg-slate-950/40 uppercase tracking-wider font-semibold">Floor {{ $room->floor }}</span>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 truncate">{{ $room->roomType->name }}</p>
                                <p class="text-sm font-semibold mt-1">Rp {{ number_format($room->roomType->base_price, 0, ',', '.') }}</p>
                            </div>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-wider">{{ $room->status }}</span>
                                @if ($room->status === 'available')
                                    <button onclick="openBookingModal('{{ $room->id }}', '{{ $room->room_number }}', '{{ $room->roomType->base_price }}')" class="text-[11px] font-bold bg-teal-500 hover:bg-teal-400 text-slate-950 px-2 py-1 rounded transition">
                                        Book
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Active Bookings & Request Forms (Right Column) -->
        <div class="space-y-6">
            <!-- Active Bookings List -->
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <h2 class="text-xl font-bold text-slate-100 mb-6">Active Bookings & Actions</h2>
                <div class="space-y-4">
                    @forelse ($activeBookings as $booking)
                        <div class="p-4 rounded-xl bg-slate-950/40 border border-slate-800 space-y-3">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-bold text-slate-200">{{ $booking->guest->name }}</p>
                                    <p class="text-xs text-slate-400">Code: <span class="font-mono text-teal-400">{{ $booking->booking_code }}</span></p>
                                </div>
                                <span class="px-2 py-0.5 text-xs rounded font-bold uppercase tracking-wider {{ $booking->status === 'checked_in' ? 'bg-blue-500/10 text-blue-400' : ($booking->status === 'checkout_pending' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20 animate-pulse' : 'bg-slate-800 text-slate-400') }}">
                                    {{ str_replace('_', ' ', $booking->status) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs text-slate-300">
                                <div>Room: <strong class="text-slate-100">{{ $booking->room->room_number }}</strong></div>
                                <div>Nights: <strong class="text-slate-100">{{ $booking->check_in_date->diffInDays($booking->check_out_date) }}</strong></div>
                                <div class="col-span-2">Duration: {{ $booking->check_in_date->format('d M') }} - {{ $booking->check_out_date->format('d M Y') }}</div>
                                
                                @if($booking->status !== 'reserved')
                                    <div class="col-span-2 pt-1.5 border-t border-slate-800/40">
                                        Deposit: 
                                        <strong class="text-teal-400 font-semibold">
                                            @if ($booking->deposit_type === 'identity_card')
                                                Tahan Kartu Identitas ({{ $booking->deposit_status }})
                                            @elseif ($booking->deposit_type === 'money')
                                                Uang Tunai Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }} ({{ $booking->deposit_status }})
                                            @else
                                                None
                                            @endif
                                        </strong>
                                    </div>
                                @endif

                                @if ($booking->laundryRequests->count() > 0)
                                    <div class="col-span-2 pt-1 border-t border-slate-800/40">
                                        Laundry Requests:
                                        <div class="mt-1 space-y-1">
                                            @foreach ($booking->laundryRequests as $lr)
                                                <div class="flex justify-between items-center text-[10px] bg-slate-950/40 px-2 py-0.5 rounded border border-slate-850">
                                                    <span class="text-slate-400 truncate max-w-[120px]">{{ $lr->notes ?? 'Laundry' }}</span>
                                                    <span class="font-bold {{ $lr->status === 'completed' ? 'text-emerald-400' : 'text-amber-400' }}">
                                                        @if ($lr->charge > 0)
                                                            Rp {{ number_format($lr->charge, 0, ',', '.') }} ({{ $lr->status }})
                                                        @else
                                                            Estimating...
                                                        @endif
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-wrap gap-2 pt-2 border-t border-slate-800/60">
                                @if ($booking->status === 'reserved')
                                    <button onclick="openCheckInModal('{{ $booking->id }}', '{{ $booking->guest->name }}', '{{ $booking->guest->phone }}', '{{ $booking->guest->identity_number }}', '{{ $booking->guest->email ?? '' }}', '{{ $booking->room->room_number }}')" class="text-xs bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold px-3 py-1.5 rounded transition">
                                        Check-In
                                    </button>
                                @endif

                                @if ($booking->status === 'checked_in')
                                    <form method="POST" action="{{ route('fo.bookings.checkout', $booking->id) }}">
                                        @csrf
                                        <button type="submit" class="text-xs bg-amber-550 hover:bg-amber-400 text-slate-950 font-bold px-3 py-1.5 rounded transition">
                                            Minta Inspeksi HK
                                        </button>
                                    </form>
                                    
                                    <button onclick="openLaundryModal('{{ $booking->id }}', '{{ $booking->room->room_number }}', '{{ $booking->guest->name }}')" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 font-medium px-3 py-1.5 rounded transition border border-slate-700">
                                        Laundry
                                    </button>
                                    
                                    <button onclick="openFoodModal('{{ $booking->id }}', '{{ $booking->room->room_number }}', '{{ $booking->guest->name }}')" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 font-medium px-3 py-1.5 rounded transition border border-slate-700">
                                        F&B Order
                                    </button>
                                @endif

                                @if ($booking->status === 'checkout_pending')
                                    @php
                                        $inspection = $booking->inspections->where('status', 'completed')->first();
                                    @endphp
                                    @if ($inspection)
                                        <form method="POST" action="{{ route('fo.bookings.checkout', $booking->id) }}" class="w-full">
                                            @csrf
                                            <div class="bg-slate-950/60 p-2.5 rounded-lg border border-slate-800 text-[11px] mb-2 space-y-1">
                                                <p class="text-emerald-400 font-semibold flex items-center justify-between">
                                                    <span>Inspeksi Selesai</span>
                                                    <span class="text-[9px] uppercase bg-emerald-500/10 text-emerald-400 px-1 py-0.5 rounded border border-emerald-500/25">OK</span>
                                                </p>
                                                <p class="text-slate-350 text-xs">Note: <span class="text-slate-200">{{ $inspection->condition_notes }}</span></p>
                                                @if ($inspection->damage_charge > 0)
                                                    <p class="text-rose-400 font-bold">Biaya Kerusakan: Rp {{ number_format($inspection->damage_charge, 0, ',', '.') }}</p>
                                                @else
                                                    <p class="text-emerald-450">Tidak ada kerusakan/denda.</p>
                                                @endif
                                            </div>
                                            <button type="submit" class="w-full text-center text-xs bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold py-2 rounded-xl transition">
                                                Confirm Checkout
                                            </button>
                                        </form>
                                    @else
                                        <div class="w-full p-2.5 rounded-lg bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs font-semibold flex items-center justify-between">
                                            <span>Menunggu Inspeksi Kamar (HK)</span>
                                            <span class="animate-pulse w-2 h-2 rounded-full bg-rose-500"></span>
                                        </div>
                                    @endif
                                @endif

                                @if ($booking->status !== 'reserved' && $booking->status !== 'checkout_pending')
                                    <a href="{{ route('fo.bookings.invoice', $booking->id) }}" class="text-xs bg-teal-500/10 text-teal-400 font-medium px-3 py-1.5 rounded transition border border-teal-500/20 hover:bg-teal-500 hover:text-slate-950 ml-auto">
                                        Invoice
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-6">No active bookings found.</p>
                    @endforelse
                </div>
            </div>

            <!-- Guest Quick Directory -->
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <h2 class="text-xl font-bold text-slate-100 mb-4">Guest Directory</h2>
                <div class="max-h-60 overflow-y-auto space-y-2">
                    @forelse ($guests as $guest)
                        <div class="p-3 rounded-lg bg-slate-950/20 border border-slate-800/60 flex items-center justify-between text-xs">
                            <div>
                                <p class="font-bold text-slate-300">{{ $guest->name }}</p>
                                <p class="text-slate-400">{{ $guest->identity_number }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-slate-300 font-semibold">{{ $guest->phone }}</p>
                                <p class="text-slate-500 text-[10px]">{{ $guest->email }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-6">No guests registered yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- 1. Book Room Modal -->
    <div id="bookingModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeBookingModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-lg p-8 shadow-2xl z-10 shadow-slate-950/50 mx-4">
            <h3 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                <span>Book Room <span id="bookingModalRoomNum" class="text-teal-400">101</span></span>
                <button onclick="closeBookingModal()" class="text-slate-400 hover:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </h3>

            <form method="POST" action="{{ route('fo.bookings.store') }}" class="space-y-4 text-sm">
                @csrf
                <input type="hidden" name="room_id" id="bookingModalRoomId">

                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Guest Full Name</label>
                        <input type="text" name="guest_name" required placeholder="Budi Santoso" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Phone Number</label>
                        <input type="text" name="guest_phone" required placeholder="081234..." class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Identity (KTP/Passport)</label>
                        <input type="text" name="guest_identity" required placeholder="3171..." class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Email Address (Optional)</label>
                        <input type="email" name="guest_email" placeholder="budi@gmail.com" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Check-In Date</label>
                        <input type="date" name="check_in_date" required min="{{ date('Y-m-d') }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Check-Out Date</label>
                        <input type="date" name="check_out_date" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Extra Beds</label>
                        <select name="extra_beds" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                            <option value="0">None</option>
                            <option value="1">1 Extra Bed (+Rp 150k/night)</option>
                            <option value="2">2 Extra Beds (+Rp 300k/night)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                            <option value="cash">Cash</option>
                            <option value="transfer">Bank Transfer</option>
                            <option value="qris">QRIS</option>
                            <option value="card">Credit Card</option>
                        </select>
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-between border-t border-slate-800 mt-6">
                    <div class="text-xs text-slate-400">
                        Room Rate: <span class="font-bold text-slate-200" id="bookingModalRate">Rp 0</span> / night
                    </div>
                    <div class="flex gap-2">
                        <button type="button" onclick="closeBookingModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-medium transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold rounded-xl transition">
                            Confirm Booking
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. Laundry Request Modal -->
    <div id="laundryModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeLaundryModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-8 shadow-2xl z-10 mx-4">
            <h3 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                <span>Laundry Request Room <span id="laundryModalRoomNum" class="text-teal-400">101</span> <span class="text-xs text-slate-400 font-normal ml-2 inline-block" id="laundryModalGuestName"></span></span>
                <button onclick="closeLaundryModal()" class="text-slate-400 hover:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </h3>

            <form id="laundryForm" method="POST" action="" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Notes (Detail pakaian kotor)</label>
                    <textarea name="notes" required placeholder="Contoh: 3 kaos hitam, 2 celana jeans" rows="4" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200"></textarea>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-slate-800 mt-6">
                    <button type="button" onclick="closeLaundryModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-medium transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold rounded-xl transition">
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 3. F&B Order Modal -->
    <div id="foodModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeFoodModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-lg p-8 shadow-2xl z-10 mx-4">
            <h3 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                <span>F&B Order Room <span id="foodModalRoomNum" class="text-teal-400">101</span> <span class="text-xs text-slate-400 font-normal ml-2 inline-block" id="foodModalGuestName"></span></span>
                <button onclick="closeFoodModal()" class="text-slate-400 hover:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </h3>

            <form id="foodForm" method="POST" action="" class="space-y-4 text-sm">
                @csrf
                <div class="max-h-60 overflow-y-auto space-y-3 pr-2" id="foodItemsContainer">
                    <label class="block text-xs font-semibold uppercase text-slate-400">Select Menu Items & Quantities</label>
                    @foreach ($foodMenus as $idx => $menu)
                        <div class="flex items-center justify-between p-3 bg-slate-950/30 border border-slate-800 rounded-xl">
                            <div>
                                <p class="font-semibold text-slate-200">{{ $menu->name }}</p>
                                <p class="text-xs text-teal-400">Rp {{ number_format($menu->price, 0, ',', '.') }} <span class="text-slate-500 uppercase text-[9px] ml-1">({{ $menu->category }})</span></p>
                            </div>
                            <div class="flex items-center gap-3">
                                <input type="hidden" name="menu_items[{{ $idx }}][id]" value="{{ $menu->id }}">
                                <span class="text-xs text-slate-400">Qty:</span>
                                <input type="number" name="menu_items[{{ $idx }}][qty]" value="0" min="0" max="10" class="w-16 bg-slate-950 border border-slate-800 rounded-lg px-2 py-1 text-center focus:border-teal-500 focus:ring-0 text-slate-200">
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-slate-800 mt-6">
                    <button type="button" onclick="closeFoodModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-medium transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold rounded-xl transition">
                        Submit Order
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 4. Check-In Modal -->
    <div id="checkInModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeCheckInModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-lg p-8 shadow-2xl z-10 mx-4">
            <h3 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                <span>Check-In Guest Room <span id="checkInRoomNum" class="text-teal-400">101</span></span>
                <button onclick="closeCheckInModal()" class="text-slate-400 hover:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </h3>

            <form id="checkInForm" method="POST" action="" class="space-y-4 text-sm">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Guest Full Name (Wajib)</label>
                        <input type="text" name="guest_name" id="checkInGuestName" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Phone Number (Wajib)</label>
                        <input type="text" name="guest_phone" id="checkInGuestPhone" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Identity KTP/Passport (Wajib)</label>
                        <input type="text" name="guest_identity" id="checkInGuestIdentity" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Email Address (Optional)</label>
                        <input type="email" name="guest_email" id="checkInGuestEmail" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                    </div>

                    <!-- Deposit Options -->
                    <div class="col-span-2 border-t border-slate-800 pt-4 mt-2">
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-3">Deposit Options (Pilih Jaminan)</label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="relative flex flex-col items-center justify-center p-3 rounded-xl border border-slate-800 bg-slate-950/20 cursor-pointer hover:border-teal-500/50 transition">
                                <input type="radio" name="deposit_type" value="none" checked class="sr-only">
                                <span class="text-xs font-bold text-slate-350">None</span>
                            </label>
                            <label class="relative flex flex-col items-center justify-center p-3 rounded-xl border border-slate-800 bg-slate-950/20 cursor-pointer hover:border-teal-500/50 transition">
                                <input type="radio" name="deposit_type" value="identity_card" class="sr-only">
                                <span class="text-xs font-bold text-slate-350">Keep ID Card</span>
                            </label>
                            <label class="relative flex flex-col items-center justify-center p-3 rounded-xl border border-slate-800 bg-slate-950/20 cursor-pointer hover:border-teal-500/50 transition">
                                <input type="radio" name="deposit_type" value="money" class="sr-only">
                                <span class="text-xs font-bold text-slate-350">Deposit</span>
                            </label>
                        </div>
                    </div>

                    <!-- Deposit Amount (shows only when 'money' is selected) -->
                    <div class="col-span-2" id="depositAmountWrapper" style="display: none;">
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Deposit Amount (IDR)</label>
                        <input type="number" name="deposit_amount" id="checkInDepositAmount" value="50000" min="0" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-slate-800 mt-6">
                    <button type="button" onclick="closeCheckInModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-medium transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold rounded-xl transition">
                        Confirm Check-In
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JS Helper script for Modals -->
    <script>
        function openBookingModal(roomId, roomNumber, basePrice) {
            document.getElementById('bookingModalRoomId').value = roomId;
            document.getElementById('bookingModalRoomNum').textContent = roomNumber;
            document.getElementById('bookingModalRate').textContent = 'Rp ' + Number(basePrice).toLocaleString('id-ID');
            document.getElementById('bookingModal').classList.remove('hidden');
        }

        function closeBookingModal() {
            document.getElementById('bookingModal').classList.add('hidden');
        }

        function openCheckInModal(bookingId, name, phone, identity, email, roomNumber) {
            document.getElementById('checkInRoomNum').textContent = roomNumber;
            document.getElementById('checkInGuestName').value = name;
            document.getElementById('checkInGuestPhone').value = phone;
            document.getElementById('checkInGuestIdentity').value = identity;
            document.getElementById('checkInGuestEmail').value = email;
            document.getElementById('checkInForm').action = '/fo/bookings/' + bookingId + '/check-in';
            
            // Reset deposit radios & amount wrapper
            document.querySelectorAll('input[name="deposit_type"]').forEach(r => {
                if (r.value === 'none') {
                    r.checked = true;
                } else {
                    r.checked = false;
                }
            });
            document.getElementById('depositAmountWrapper').style.display = 'none';
            document.getElementById('checkInDepositAmount').value = '50000';
            
            document.getElementById('checkInModal').classList.remove('hidden');
        }

        function closeCheckInModal() {
            document.getElementById('checkInModal').classList.add('hidden');
        }

        function openLaundryModal(bookingId, roomNumber, guestName) {
            document.getElementById('laundryModalRoomNum').textContent = roomNumber;
            document.getElementById('laundryModalGuestName').textContent = '(' + guestName + ')';
            document.getElementById('laundryForm').action = '/fo/bookings/' + bookingId + '/laundry';
            document.getElementById('laundryModal').classList.remove('hidden');
        }

        function closeLaundryModal() {
            document.getElementById('laundryModal').classList.add('hidden');
        }

        function openFoodModal(bookingId, roomNumber, guestName) {
            document.getElementById('foodModalRoomNum').textContent = roomNumber;
            document.getElementById('foodModalGuestName').textContent = '(' + guestName + ')';
            document.getElementById('foodForm').action = '/fo/bookings/' + bookingId + '/food';
            document.getElementById('foodModal').classList.remove('hidden');
        }

        function closeFoodModal() {
            document.getElementById('foodModal').classList.add('hidden');
        }

        // Attach listeners for deposit type changes
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('input[name="deposit_type"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.value === 'money') {
                        document.getElementById('depositAmountWrapper').style.display = 'block';
                    } else {
                        document.getElementById('depositAmountWrapper').style.display = 'none';
                    }
                });
            });
        });
    </script>
</x-app-layout>
