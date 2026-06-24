<x-app-layout>
    <x-slot name="title">Reports & Hotel Performance</x-slot>

    <!-- Role Portal Highlights -->
    @if(auth()->user()->isFB())
        <div class="mb-8 p-6 rounded-2xl bg-teal-500/10 border border-teal-500/20 text-teal-400">
            <h3 class="font-bold text-lg mb-2">F&B Department Summary</h3>
            <p class="text-sm text-slate-350">Total F&B orders processed: <strong class="text-slate-100">{{ $fbTotalOrders }} orders</strong> (with {{ $fbDeliveredOrders }} delivered). Total generated F&B revenue: <strong class="text-teal-350">Rp {{ number_format($fbTotalRevenue, 0, ',', '.') }}</strong>.</p>
        </div>
    @elseif(auth()->user()->isHK())
        <div class="mb-8 p-6 rounded-2xl bg-violet-500/10 border border-violet-500/20 text-violet-400">
            <h3 class="font-bold text-lg mb-2">Housekeeping Department Summary</h3>
            <p class="text-sm text-slate-350">Total Laundry service revenue: <strong class="text-slate-100">Rp {{ number_format($totalLaundryRevenue, 0, ',', '.') }}</strong>. Incident damage penalties collected: <strong class="text-rose-400">Rp {{ number_format($totalDamageRevenue, 0, ',', '.') }}</strong>. Active room status highlights: <span class="text-rose-350">{{ $roomStatusCounts['dirty'] ?? 0 }} dirty</span> and <span class="text-violet-350">{{ $roomStatusCounts['cleaning'] ?? 0 }} cleaning</span> rooms.</p>
        </div>
    @endif

    <!-- Top Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Revenue Card -->
        <div class="p-6 rounded-2xl bg-gradient-to-br from-teal-500/10 to-emerald-500/5 border border-teal-500/20 backdrop-blur-xl relative overflow-hidden group shadow-lg shadow-teal-500/5">
            <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-teal-500/10 rounded-full blur-3xl transition duration-500 group-hover:scale-110"></div>
            <p class="text-sm font-medium text-slate-400">Total Accumulated Revenue</p>
            <p class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-emerald-400 mt-2">
                Rp {{ number_format($grandTotalRevenue, 0, ',', '.') }}
            </p>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-slate-400">
                <span>Rooms, F&B, Laundry, & Damages</span>
            </div>
        </div>

        <!-- Occupancy Card -->
        <div class="p-6 rounded-2xl bg-gradient-to-br from-blue-500/10 to-indigo-500/5 border border-blue-500/20 backdrop-blur-xl relative overflow-hidden group shadow-lg shadow-blue-500/5">
            <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl transition duration-500 group-hover:scale-110"></div>
            <p class="text-sm font-medium text-slate-400">Average Room Occupancy</p>
            <p class="text-3xl font-bold text-blue-400 mt-2">{{ $occupancyRate }}%</p>
            <div class="mt-4 w-full bg-slate-950/60 rounded-full h-2 overflow-hidden border border-slate-800">
                <div class="bg-blue-500 h-full rounded-full" style="width: {{ $occupancyRate }}%"></div>
            </div>
        </div>

        <!-- Reservations Card -->
        <div class="p-6 rounded-2xl bg-gradient-to-br from-amber-500/10 to-orange-500/5 border border-amber-500/20 backdrop-blur-xl relative overflow-hidden group shadow-lg shadow-amber-500/5">
            <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-amber-500/10 rounded-full blur-3xl transition duration-500 group-hover:scale-110"></div>
            <p class="text-sm font-medium text-slate-400">Total Bookings Managed</p>
            <p class="text-3xl font-bold text-amber-400 mt-2">{{ $totalBookings }}</p>
            <div class="mt-4 flex gap-4 text-xs text-slate-400">
                <div>Active: <strong class="text-slate-200">{{ $checkedInCount }}</strong></div>
                <div>Reserved: <strong class="text-slate-200">{{ $reservedCount }}</strong></div>
                <div>Completed: <strong class="text-slate-200">{{ $checkedOutCount }}</strong></div>
            </div>
        </div>
    </div>

    <!-- Details Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- 1. Revenue Ledger & Breakdown (Left Column) -->
        <div class="space-y-6">
            <!-- Summary Ledger -->
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <h2 class="text-xl font-bold text-slate-100 mb-6">Financial Revenue Summary</h2>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-4 bg-slate-950/40 border border-slate-850 rounded-xl">
                        <div>
                            <p class="font-bold text-slate-200">Room Base & Extra Beds</p>
                            <p class="text-xs text-slate-400">Includes pricing & bed charges</p>
                        </div>
                        <p class="font-bold text-slate-100">Rp {{ number_format($totalRoomRevenue, 0, ',', '.') }}</p>
                    </div>

                    <div class="flex justify-between items-center p-4 bg-slate-950/40 border border-slate-850 rounded-xl">
                        <div>
                            <p class="font-bold text-slate-200">Food & Beverage Services</p>
                            <p class="text-xs text-slate-400">Revenue from delivered room orders</p>
                        </div>
                        <p class="font-bold text-slate-100">Rp {{ number_format($fbTotalRevenue, 0, ',', '.') }}</p>
                    </div>

                    <div class="flex justify-between items-center p-4 bg-slate-950/40 border border-slate-850 rounded-xl">
                        <div>
                            <p class="font-bold text-slate-200">Laundry Services</p>
                            <p class="text-xs text-slate-400">Revenue from completed requests</p>
                        </div>
                        <p class="font-bold text-slate-100">Rp {{ number_format($totalLaundryRevenue, 0, ',', '.') }}</p>
                    </div>

                    <div class="flex justify-between items-center p-4 bg-slate-950/40 border border-slate-850 rounded-xl">
                        <div>
                            <p class="font-bold text-slate-200 text-rose-400">Damage Penalties</p>
                            <p class="text-xs text-rose-400/60">Charged during room inspections</p>
                        </div>
                        <p class="font-bold text-rose-400">Rp {{ number_format($totalDamageRevenue, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Revenue by Room Type -->
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <h2 class="text-xl font-bold text-slate-100 mb-6">Revenue Breakdown by Room Type</h2>
                <div class="space-y-3">
                    @foreach ($roomTypeRevenue as $typeName => $revenue)
                        <div>
                            <div class="flex justify-between text-sm mb-1.5">
                                <span class="font-medium text-slate-300">{{ $typeName }}</span>
                                <span class="font-bold text-slate-200">Rp {{ number_format($revenue, 0, ',', '.') }}</span>
                            </div>
                            @php
                                $maxRevenue = max(array_values($roomTypeRevenue)) ?: 1;
                                $percentage = round(($revenue / $maxRevenue) * 100);
                            @endphp
                            <div class="w-full bg-slate-950/60 rounded-full h-1.5 overflow-hidden border border-slate-850">
                                <div class="bg-teal-400 h-full rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 2. Occupancy Log & Recent Bookings (Right Column) -->
        <div class="space-y-6">
            <!-- Room status break down -->
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <h2 class="text-xl font-bold text-slate-100 mb-6">Room Status Ledger</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-center">
                    @php
                        $statuses = ['available', 'reserved', 'occupied', 'dirty', 'cleaning', 'maintenance'];
                    @endphp
                    @foreach ($statuses as $st)
                        @php
                            $badge = match($st) {
                                'available' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                'reserved' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                'occupied' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                'dirty' => 'bg-rose-500/10 text-rose-400 border border-rose-500/20',
                                'cleaning' => 'bg-violet-500/10 text-violet-400 border border-violet-500/20',
                                'maintenance' => 'bg-slate-800 text-slate-500 border border-slate-800/80',
                            };
                        @endphp
                        <div class="p-4 rounded-xl bg-slate-950/30 border border-slate-850">
                            <span class="text-xs uppercase tracking-wider text-slate-400 font-semibold">{{ $st }}</span>
                            <p class="text-2xl font-bold mt-2 {{ $badge }} py-1 px-3 rounded-xl inline-block">{{ $roomStatusCounts[$st] ?? 0 }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent bookings table -->
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <h2 class="text-xl font-bold text-slate-100 mb-4">Recent Bookings Log</h2>
                <div class="max-h-80 overflow-y-auto space-y-2.5 pr-1">
                    @forelse ($recentBookings as $bk)
                        <div class="p-3.5 rounded-xl bg-slate-950/40 border border-slate-850 text-xs flex justify-between items-center">
                            <div>
                                <p class="font-bold text-slate-200">{{ $bk->guest->name }}</p>
                                <p class="text-slate-400 mt-0.5">Room {{ $bk->room->room_number }} ({{ $bk->room->roomType->name }})</p>
                                <p class="text-[10px] text-slate-500">Period: {{ $bk->check_in_date->format('d M') }} - {{ $bk->check_out_date->format('d M Y') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 text-[9px] rounded font-bold uppercase tracking-wider block mb-1 text-center {{ $bk->status === 'checked_out' ? 'bg-slate-800 text-slate-500' : 'bg-teal-500/10 text-teal-400 border border-teal-500/20' }}">
                                    {{ $bk->status }}
                                </span>
                                <span class="font-bold text-slate-300">Rp {{ number_format($bk->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-6">No bookings registered yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
