<x-app-layout>
    <x-slot name="title">Housekeeping Dashboard</x-slot>

    <!-- Top Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- 1. Room Cleaning Tasks (Left Column, takes 2 spaces) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <h2 class="text-xl font-bold text-slate-100 mb-6">Cleaning & Maintenance Grid</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($rooms as $room)
                        @php
                            $roomColors = match($room->status) {
                                'dirty' => 'bg-rose-500/10 border-rose-500/30 text-rose-400',
                                'cleaning' => 'bg-violet-500/10 border-violet-500/30 text-violet-400',
                                'maintenance' => 'bg-slate-900 border-slate-800 text-slate-400',
                                'available' => 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400',
                                default => 'bg-slate-900/40 border-slate-800 text-slate-400',
                            };
                        @endphp
                        <div class="p-4 rounded-xl border flex flex-col justify-between h-36 {{ $roomColors }}">
                            <div class="flex justify-between items-start">
                                <span class="text-lg font-bold tracking-wide">Room {{ $room->room_number }}</span>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-slate-950/40 uppercase tracking-wider font-semibold">{{ $room->roomType->name }}</span>
                            </div>
                            
                            <div class="text-xs flex flex-wrap items-center justify-between gap-2 mt-1">
                                <span>Status: <strong class="uppercase text-[11px] font-bold">{{ $room->status }}</strong></span>
                                <form method="POST" action="{{ route('hk.rooms.update_status', $room->id) }}">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" class="bg-slate-950 border border-slate-850 text-[10px] text-slate-300 rounded px-1.5 py-0.5 focus:border-teal-500 focus:ring-0">
                                        <option value="available" {{ $room->status === 'available' ? 'selected' : '' }}>Available</option>
                                        <option value="dirty" {{ $room->status === 'dirty' ? 'selected' : '' }}>Dirty</option>
                                        <option value="cleaning" {{ $room->status === 'cleaning' ? 'selected' : '' }}>Cleaning</option>
                                        <option value="maintenance" {{ $room->status === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    </select>
                                </form>
                            </div>

                            <div class="mt-2 flex gap-1.5 justify-end">
                                @if ($room->status === 'dirty')
                                    <form method="POST" action="{{ route('hk.rooms.start_cleaning', $room->id) }}">
                                        @csrf
                                        <button type="submit" class="text-xs bg-violet-500 hover:bg-violet-400 text-slate-950 font-bold px-2.5 py-1.5 rounded-lg transition">
                                            Start Clean
                                        </button>
                                    </form>
                                @endif

                                @if ($room->status === 'cleaning' || $room->status === 'dirty')
                                    <form method="POST" action="{{ route('hk.rooms.finish_cleaning', $room->id) }}">
                                        @csrf
                                        <button type="submit" class="text-xs bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold px-2.5 py-1.5 rounded-lg transition">
                                            Mark Clean
                                        </button>
                                    </form>
                                @endif

                                @if ($room->status === 'available')
                                    <form method="POST" action="{{ route('hk.rooms.maintenance', $room->id) }}">
                                        @csrf
                                        <button type="submit" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 font-medium px-2.5 py-1.5 rounded-lg transition border border-slate-700">
                                            Maintenance
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 2. Checkout Inspections & Laundry (Right Column) -->
        <div class="space-y-6">
            <!-- Pending checkout Inspections -->
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <h2 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                    <span>Checkout Inspections</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-rose-500/10 text-rose-400 border border-rose-500/20 font-bold">{{ $pendingInspections->count() }}</span>
                </h2>
                
                <div class="space-y-4">
                    @forelse ($pendingInspections as $inspection)
                        <div class="p-4 rounded-xl bg-slate-950/40 border border-slate-800 space-y-3">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-bold text-slate-200">Room {{ $inspection->room->room_number }}</p>
                                    <p class="text-xs text-slate-400">Guest: <strong class="text-slate-300">{{ $inspection->booking->guest->name }}</strong></p>
                                </div>
                                <span class="px-2 py-0.5 text-[10px] rounded bg-rose-500/10 border border-rose-500/20 text-rose-400 uppercase font-bold tracking-wider animate-pulse">
                                    Pending
                                </span>
                            </div>

                            <button onclick="openInspectionModal('{{ $inspection->id }}', '{{ $inspection->room->room_number }}')" class="w-full text-center text-xs bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold py-2 rounded-xl transition">
                                Complete Room Check
                            </button>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-6">No inspections pending checkout.</p>
                    @endforelse
                </div>
            </div>

            <!-- Laundry Requests Management -->
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <h2 class="text-xl font-bold text-slate-100 mb-6">Laundry Operations</h2>
                <div class="space-y-4">
                    @forelse ($laundryRequests as $request)
                        <div class="p-4 rounded-xl bg-slate-950/40 border border-slate-800 space-y-3">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-bold text-slate-200">Room {{ $request->room->room_number }}</p>
                                    <p class="text-xs text-slate-400">Guest: <strong class="text-slate-300">{{ $request->booking->guest->name }}</strong></p>
                                </div>
                                @php
                                    $laundryStatusColors = match($request->status) {
                                        'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                        'processing' => 'bg-violet-500/10 text-violet-400 border border-violet-500/20',
                                        'completed' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                        default => 'bg-slate-800 text-slate-400',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 text-[10px] rounded font-bold uppercase tracking-wider {{ $laundryStatusColors }}">
                                    {{ $request->status }}
                                </span>
                            </div>

                            <p class="text-xs text-slate-300 bg-slate-950/30 p-2 rounded-lg border border-slate-850">
                                {{ $request->notes ?? 'No details provided.' }}
                            </p>

                             <div class="flex flex-col gap-2 pt-1">
                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-slate-400">Charge: <strong class="text-slate-200">Rp {{ number_format($request->charge, 0, ',', '.') }}</strong></span>
                                </div>
                                
                                @if ($request->status !== 'completed')
                                    <form method="POST" action="{{ route('hk.laundry.update', $request->id) }}" class="flex flex-col gap-2 bg-slate-950/40 p-3 rounded-xl border border-slate-850 mt-1">
                                        @csrf
                                        <div class="flex items-center gap-2">
                                            <span class="text-[10px] uppercase text-slate-400 font-bold shrink-0">Biaya (Rp):</span>
                                            <input type="number" name="charge" value="{{ $request->charge > 0 ? intval($request->charge) : '' }}" placeholder="Set harga..." required class="w-full bg-slate-900 border border-slate-800 text-slate-200 text-xs rounded-lg px-2.5 py-1 focus:border-teal-500 focus:ring-0">
                                        </div>
                                        <div class="flex items-center justify-between gap-1.5">
                                            <select name="status" class="bg-slate-900 border border-slate-800 text-slate-200 text-[11px] rounded-lg px-2 py-1 focus:border-teal-500 focus:ring-0">
                                                @if ($request->status === 'pending')
                                                    <option value="processing">Process</option>
                                                @endif
                                                <option value="completed">Complete</option>
                                            </select>
                                            <button type="submit" class="bg-teal-500 hover:bg-teal-400 text-slate-950 px-3 py-1 rounded-lg font-bold text-[11px] transition">
                                                Update
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-6">No laundry requests registered.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Complete Inspection Modal -->
    <div id="inspectionModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeInspectionModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-8 shadow-2xl z-10 mx-4">
            <h3 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                <span>Inspection Room <span id="inspectionModalRoomNum" class="text-teal-400">101</span></span>
                <button onclick="closeInspectionModal()" class="text-slate-400 hover:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </h3>

            <form id="inspectionForm" method="POST" action="" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Room Condition Notes</label>
                    <textarea name="condition_notes" required placeholder="e.g. All facilities intact, or Broken mirror glass..." rows="3" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Damage penalty charge (IDR)</label>
                    <input type="number" name="damage_charge" value="0" required placeholder="0" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-slate-800 mt-6">
                    <button type="button" onclick="closeInspectionModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-medium transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold rounded-xl transition">
                        Complete Check
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JS helper -->
    <script>
        function openInspectionModal(inspectionId, roomNumber) {
            document.getElementById('inspectionModalRoomNum').textContent = roomNumber;
            document.getElementById('inspectionForm').action = '/hk/inspections/' + inspectionId + '/complete';
            document.getElementById('inspectionModal').classList.remove('hidden');
        }

        function closeInspectionModal() {
            document.getElementById('inspectionModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
