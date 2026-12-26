<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-[#202820]">Users, Roles & Customers</h1>
        <p class="text-xs text-[#777777]">Manage admin staff accounts, RBAC roles, granular permission matrix, and customers.</p>
    </div>

    @if(session('msg'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('msg') }}</div>
    @endif

    <div class="flex flex-wrap gap-1.5">
        @foreach(['users' => 'Admin Users', 'roles' => 'Roles', 'permissions' => 'Permissions Matrix', 'customers' => 'Customers'] as $k => $lbl)
            <button type="button" wire:click="$set('tab', '{{ $k }}')" class="h-8.5 px-3.5 rounded-full text-xs font-semibold border cursor-pointer {{ $tab === $k ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200' }}">{{ $lbl }}</button>
        @endforeach
    </div>

    @if($tab === 'users')
        <form wire:submit="createUser" class="bg-white rounded-2xl border border-gray-200 p-5 grid sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-3"><label class="block text-xs font-bold mb-1">Name *</label><input type="text" wire:model="userName" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-3"><label class="block text-xs font-bold mb-1">Email *</label><input type="email" wire:model="userEmail" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">Password *</label><input type="password" wire:model="userPassword" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold mb-1">Role</label>
                <select wire:model="userRoleId" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">@foreach($roles as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach</select>
            </div>
            <button type="submit" class="sm:col-span-2 h-10 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Add Staff</button>
        </form>
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F7F8F6] text-[#777777] text-xs uppercase"><tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Roles</th><th class="px-5 py-3">Status</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($users as $u)
                        <tr>
                            <td class="px-5 py-3 font-semibold">{{ $u->name }}</td>
                            <td class="px-5 py-3 text-[#777777]">{{ $u->email }}</td>
                            <td class="px-5 py-3">{{ $u->roles->pluck('name')->implode(', ') }}</td>
                            <td class="px-5 py-3"><button type="button" wire:click="toggleUserActive({{ $u->id }})" class="px-2.5 py-0.5 rounded-full text-xs font-bold cursor-pointer {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @elseif($tab === 'roles')
        <form wire:submit="createRole" class="bg-white rounded-2xl border border-gray-200 p-5 flex flex-wrap gap-3">
            <input type="text" wire:model="roleName" placeholder="Role name" class="flex-1 h-10 px-3 rounded-xl border border-gray-300 text-sm">
            <input type="text" wire:model="roleDescription" placeholder="Description" class="flex-1 h-10 px-3 rounded-xl border border-gray-300 text-sm">
            <button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Create Role</button>
        </form>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach($roles as $r)
                <div class="bg-white rounded-2xl border border-gray-200 p-4 space-y-1">
                    <div class="font-bold text-[#202820]">{{ $r->name }}</div>
                    <div class="text-xs text-[#777777]">{{ $r->description }}</div>
                    <div class="text-xs font-semibold text-[#164B35] pt-2">{{ $r->users_count }} staff · {{ $r->permissions_count }} permissions</div>
                </div>
            @endforeach
        </div>
    @elseif($tab === 'permissions')
        <div class="bg-white rounded-2xl border border-gray-200 p-5 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <select wire:model.live="selectedRoleId" class="h-10 px-3 rounded-xl border border-gray-300 text-sm font-semibold">
                    @foreach($roles as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach
                </select>
                <button type="button" wire:click="savePermissions" class="h-10 px-5 rounded-xl bg-[#F58232] text-white text-sm font-bold cursor-pointer">Save Permissions</button>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($permissions as $grp => $items)
                    <div class="p-3.5 rounded-xl bg-[#F7F8F6] border border-gray-200 space-y-2">
                        <div class="text-xs font-bold uppercase text-[#164B35]">{{ $grp }}</div>
                        @foreach($items as $perm)
                            <label class="flex items-center gap-2 text-xs cursor-pointer"><input type="checkbox" wire:model="selectedPerms" value="{{ $perm->id }}" class="accent-[#164B35]"> {{ $perm->name }}</label>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F7F8F6] text-[#777777] text-xs uppercase"><tr><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Phone</th><th class="px-5 py-3">Address</th><th class="px-5 py-3">Orders</th><th class="px-5 py-3">Total Spent</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($customers as $c)
                        <tr>
                            <td class="px-5 py-3 font-semibold">{{ $c->customer_name }}</td>
                            <td class="px-5 py-3">{{ $c->customer_phone }}</td>
                            <td class="px-5 py-3 text-xs text-[#777777]">{{ $c->last_address }}</td>
                            <td class="px-5 py-3 font-bold">{{ $c->orders_count }}</td>
                            <td class="px-5 py-3 font-bold text-[#164B35]">৳{{ number_format((float) $c->total_spent) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-[#777777]">No customers found yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
