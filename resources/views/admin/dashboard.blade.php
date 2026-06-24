<x-app-layout>
    <x-slot name="title">Administrator Control Panel</x-slot>

    <!-- Top Columns -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- 1. Staff User Management (Left Column, takes 2 spaces) -->
        <div class="xl:col-span-2 space-y-6">
            <!-- User accounts list -->
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-slate-100">Hotel Staff Directory</h2>
                    <button onclick="openAddUserModal()" class="text-xs bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold px-3 py-1.5 rounded-lg transition">
                        Add New Staff
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead>
                            <tr class="border-b border-slate-800 text-slate-400 font-semibold text-xs uppercase tracking-wider">
                                <th class="pb-3">Name</th>
                                <th class="pb-3">Email Address</th>
                                <th class="pb-3">Role Department</th>
                                <th class="pb-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/40">
                            @foreach ($users as $u)
                                <tr>
                                    <td class="py-4 font-medium text-slate-200">
                                        {{ $u->name }}
                                        @if (auth()->id() === $u->id)
                                            <span class="text-[9px] bg-teal-500/10 text-teal-400 border border-teal-500/20 px-1.5 py-0.5 rounded ml-1 font-bold">YOU</span>
                                        @endif
                                    </td>
                                    <td class="py-4 text-slate-400">{{ $u->email }}</td>
                                    <td class="py-4 font-medium">
                                        @php
                                            $roleBadge = match($u->role_id) {
                                                1 => 'bg-teal-500/10 text-teal-400 border border-teal-500/20',
                                                2 => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                                3 => 'bg-violet-500/10 text-violet-400 border border-violet-500/20',
                                                4 => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                                default => 'bg-slate-800 text-slate-400',
                                            };
                                        @endphp
                                        <span class="px-2.5 py-0.5 text-xs rounded font-bold uppercase tracking-wider {{ $roleBadge }}">
                                            {{ $u->role->name }}
                                        </span>
                                    </td>
                                    <td class="py-4 text-right">
                                        <button onclick="openEditUserModal('{{ $u->id }}', '{{ $u->name }}', '{{ $u->email }}', '{{ $u->role_id }}')" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg border border-slate-700 transition">
                                            Edit Staff
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Room Configuration List -->
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-slate-100">Hotel Rooms Directory</h2>
                    <button onclick="openAddRoomModal()" class="text-xs bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold px-3 py-1.5 rounded-lg transition">
                        Add New Room
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead>
                            <tr class="border-b border-slate-800 text-slate-400 font-semibold text-xs uppercase tracking-wider">
                                <th class="pb-3">Room Number</th>
                                <th class="pb-3">Room Type</th>
                                <th class="pb-3">Floor Level</th>
                                <th class="pb-3">Status</th>
                                <th class="pb-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/40">
                            @foreach ($rooms as $r)
                                <tr>
                                    <td class="py-4 font-bold text-slate-200">Room {{ $r->room_number }}</td>
                                    <td class="py-4 text-slate-400">{{ $r->roomType->name }}</td>
                                    <td class="py-4 text-slate-400">Floor {{ $r->floor }}</td>
                                    <td class="py-4">
                                        @php
                                            $rmStatus = match($r->status) {
                                                'available' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                                'reserved' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                                'occupied' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                                'dirty' => 'bg-rose-500/10 text-rose-400 border border-rose-500/20',
                                                'cleaning' => 'bg-violet-500/10 text-violet-400 border border-violet-500/20',
                                                default => 'bg-slate-800 text-slate-400',
                                            };
                                        @endphp
                                        <span class="px-2 py-0.5 text-[10px] rounded font-bold uppercase tracking-wider {{ $rmStatus }}">
                                            {{ $r->status }}
                                        </span>
                                    </td>
                                    <td class="py-4 text-right flex justify-end gap-1.5">
                                        <button onclick="openEditRoomModal('{{ $r->id }}', '{{ $r->room_number }}', '{{ $r->room_type_id }}', '{{ $r->floor }}', '{{ $r->status }}')" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 px-2.5 py-1.5 rounded-lg border border-slate-700 transition">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.rooms.destroy', $r->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete Room {{ $r->room_number }}?')" class="text-xs bg-rose-500/10 border border-rose-500/20 text-rose-400 px-2.5 py-1.5 rounded-lg transition hover:bg-rose-500 hover:text-slate-950">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 2. Room Types and Pricing Control (Right Column) -->
        <div class="space-y-6">
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 backdrop-blur-xl">
                <h2 class="text-xl font-bold text-slate-100 mb-6">Room Type Pricing Control</h2>
                
                <div class="space-y-4">
                    @foreach ($roomTypes as $type)
                        <div class="p-4 rounded-xl bg-slate-950/40 border border-slate-850 space-y-3">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-bold text-slate-200 text-base">{{ $type->name }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Capacity: {{ $type->capacity }} persons</p>
                                </div>
                                <span class="px-2 py-0.5 text-[9px] rounded font-bold uppercase tracking-wider {{ $type->breakfast_included ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-slate-800 text-slate-500' }}">
                                    Breakfast: {{ $type->breakfast_included ? 'Included' : 'No' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between pt-2 border-t border-slate-800/40">
                                <span class="text-teal-400 font-bold text-base">Rp {{ number_format($type->base_price, 0, ',', '.') }} <span class="text-xs text-slate-400 font-normal">/ night</span></span>
                                
                                <button onclick="openEditRoomTypeModal('{{ $type->id }}', '{{ $type->name }}', '{{ $type->capacity }}', '{{ $type->base_price }}', '{{ $type->breakfast_included }}')" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 py-1.5 rounded-lg border border-slate-700 transition">
                                    Config Price
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- 1. Add Staff Modal -->
    <div id="addUserModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeAddUserModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-8 shadow-2xl z-10 mx-4">
            <h3 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                <span>Add Staff Account</span>
                <button onclick="closeAddUserModal()" class="text-slate-400 hover:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </h3>

            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Full Name</label>
                    <input type="text" name="name" required placeholder="Siti Aminah" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Email Address</label>
                    <input type="email" name="email" required placeholder="siti@ayla.com" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Login Password</label>
                    <input type="password" name="password" required placeholder="Min 8 characters" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Role / Department</label>
                    <select name="role_id" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-slate-800 mt-6">
                    <button type="button" onclick="closeAddUserModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-medium transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold rounded-xl transition">
                        Create Account
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. Edit Staff Modal -->
    <div id="editUserModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeEditUserModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-8 shadow-2xl z-10 mx-4">
            <h3 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                <span>Edit Staff Account</span>
                <button onclick="closeEditUserModal()" class="text-slate-400 hover:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </h3>

            <form id="editUserForm" method="POST" action="" class="space-y-4 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Full Name</label>
                    <input type="text" name="name" id="editUserName" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Email Address</label>
                    <input type="email" name="email" id="editUserEmail" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Login Password (Leave empty if no change)</label>
                    <input type="password" name="password" placeholder="New password" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Role / Department</label>
                    <select name="role_id" id="editUserRoleId" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-slate-800 mt-6">
                    <button type="button" onclick="closeEditUserModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-medium transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold rounded-xl transition">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 3. Add Room Modal -->
    <div id="addRoomModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeAddRoomModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-8 shadow-2xl z-10 mx-4">
            <h3 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                <span>Add New Hotel Room</span>
                <button onclick="closeAddRoomModal()" class="text-slate-400 hover:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </h3>

            <form method="POST" action="{{ route('admin.rooms.store') }}" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Room Number</label>
                    <input type="text" name="room_number" required placeholder="e.g. 104" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Room Type Category</label>
                    <select name="room_type_id" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                        @foreach ($roomTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Floor Level</label>
                    <input type="number" name="floor" required placeholder="1" min="1" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Initial Status</label>
                    <select name="status" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                        <option value="available">Available</option>
                        <option value="dirty">Dirty</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-slate-800 mt-6">
                    <button type="button" onclick="closeAddRoomModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-medium transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold rounded-xl transition">
                        Save Room
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 4. Edit Room Modal -->
    <div id="editRoomModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeEditRoomModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-8 shadow-2xl z-10 mx-4">
            <h3 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                <span>Edit Room Configuration</span>
                <button onclick="closeEditRoomModal()" class="text-slate-400 hover:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </h3>

            <form id="editRoomForm" method="POST" action="" class="space-y-4 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Room Number</label>
                    <input type="text" name="room_number" id="editRoomNum" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Room Type Category</label>
                    <select name="room_type_id" id="editRoomTypeId" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                        @foreach ($roomTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Floor Level</label>
                    <input type="number" name="floor" id="editRoomFloor" required min="1" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Status</label>
                    <select name="status" id="editRoomStatus" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                        <option value="available">Available</option>
                        <option value="reserved">Reserved</option>
                        <option value="occupied">Occupied</option>
                        <option value="dirty">Dirty</option>
                        <option value="cleaning">Cleaning</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-slate-800 mt-6">
                    <button type="button" onclick="closeEditRoomModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-medium transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold rounded-xl transition">
                        Update Room
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 5. Edit Room Type / Price Modal -->
    <div id="editRoomTypeModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeEditRoomTypeModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-8 shadow-2xl z-10 mx-4">
            <h3 class="text-xl font-bold text-slate-100 mb-6 flex items-center justify-between">
                <span>Configure <span id="editRoomTypeName" class="text-teal-400">Standard Room</span></span>
                <button onclick="closeEditRoomTypeModal()" class="text-slate-400 hover:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </h3>

            <form id="editRoomTypeForm" method="POST" action="" class="space-y-4 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Max Capacity (persons)</label>
                    <input type="number" name="capacity" id="editRoomTypeCapacity" required min="1" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Base Price / night (IDR)</label>
                    <input type="number" name="base_price" id="editRoomTypePrice" required min="0" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Breakfast Included</label>
                    <select name="breakfast_included" id="editRoomTypeBreakfast" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 focus:border-teal-500 focus:ring-0 text-slate-200">
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-slate-800 mt-6">
                    <button type="button" onclick="closeEditRoomTypeModal()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-medium transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold rounded-xl transition">
                        Update Config
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JS helpers -->
    <script>
        function openAddUserModal() {
            document.getElementById('addUserModal').classList.remove('hidden');
        }
        function closeAddUserModal() {
            document.getElementById('addUserModal').classList.add('hidden');
        }

        function openEditUserModal(id, name, email, roleId) {
            document.getElementById('editUserForm').action = '/admin/users/' + id;
            document.getElementById('editUserName').value = name;
            document.getElementById('editUserEmail').value = email;
            document.getElementById('editUserRoleId').value = roleId;
            document.getElementById('editUserModal').classList.remove('hidden');
        }
        function closeEditUserModal() {
            document.getElementById('editUserModal').classList.add('hidden');
        }

        function openAddRoomModal() {
            document.getElementById('addRoomModal').classList.remove('hidden');
        }
        function closeAddRoomModal() {
            document.getElementById('addRoomModal').classList.add('hidden');
        }

        function openEditRoomModal(id, num, typeId, floor, status) {
            document.getElementById('editRoomForm').action = '/admin/rooms/' + id;
            document.getElementById('editRoomNum').value = num;
            document.getElementById('editRoomTypeId').value = typeId;
            document.getElementById('editRoomFloor').value = floor;
            document.getElementById('editRoomStatus').value = status;
            document.getElementById('editRoomModal').classList.remove('hidden');
        }
        function closeEditRoomModal() {
            document.getElementById('editRoomModal').classList.add('hidden');
        }

        function openEditRoomTypeModal(id, name, capacity, price, breakfast) {
            document.getElementById('editRoomTypeForm').action = '/admin/room-types/' + id;
            document.getElementById('editRoomTypeName').textContent = name;
            document.getElementById('editRoomTypeCapacity').value = capacity;
            // base_price has casting as decimal:2, let's round it to integer
            document.getElementById('editRoomTypePrice').value = Math.round(price);
            document.getElementById('editRoomTypeBreakfast').value = breakfast === '1' || breakfast === true ? '1' : '0';
            document.getElementById('editRoomTypeModal').classList.remove('hidden');
        }
        function closeEditRoomTypeModal() {
            document.getElementById('editRoomTypeModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
