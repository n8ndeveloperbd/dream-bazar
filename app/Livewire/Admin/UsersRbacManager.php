<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;
use Livewire\Component;

class UsersRbacManager extends Component
{
    #[Url(as: 'tab')]
    public string $tab = 'users';

    // New admin user
    public string $userName = '';
    public string $userEmail = '';
    public string $userPhone = '';
    public string $userPassword = '';
    public ?int $userRoleId = null;

    // New role
    public string $roleName = '';
    public string $roleDescription = '';

    // Permission matrix selection
    public ?int $selectedRoleId = null;
    /** @var array<int, int> */
    public array $selectedPerms = [];

    public function mount(string $initialTab = 'users'): void
    {
        $this->tab = request()->query('tab', $initialTab);
        $firstRole = Role::first();
        $this->userRoleId = $firstRole?->id;
        $this->selectedRoleId = $firstRole?->id;
        $this->loadRolePermissions();
    }

    public function updatedSelectedRoleId(): void
    {
        $this->loadRolePermissions();
    }

    protected function loadRolePermissions(): void
    {
        if (! $this->selectedRoleId) {
            $this->selectedPerms = [];

            return;
        }
        $role = Role::with('permissions:id')->find($this->selectedRoleId);
        $this->selectedPerms = $role ? $role->permissions->pluck('id')->map(fn ($id) => (int) $id)->all() : [];
    }

    public function createUser(): void
    {
        abort_unless(auth()->user()?->hasPermission('users.manage'), 403);
        $this->validate([
            'userName' => ['required', 'string', 'max:120'],
            'userEmail' => ['required', 'email', 'unique:users,email'],
            'userPassword' => ['required', 'string', 'min:8'],
            'userRoleId' => ['required', 'exists:roles,id'],
        ]);

        $user = User::create([
            'name' => $this->userName,
            'email' => $this->userEmail,
            'phone' => $this->userPhone ?: null,
            'password' => Hash::make($this->userPassword),
            'is_admin' => true,
            'is_active' => true,
        ]);
        $user->roles()->sync([$this->userRoleId]);
        AuditLog::record('admin_user.created', $user);
        $this->reset(['userName', 'userEmail', 'userPhone', 'userPassword']);
        session()->flash('msg', 'Admin staff account created.');
    }

    public function toggleUserActive(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('users.manage'), 403);
        if ($id === auth()->id()) {
            return;
        }
        $u = User::findOrFail($id);
        $u->update(['is_active' => ! $u->is_active]);
    }

    public function createRole(): void
    {
        abort_unless(auth()->user()?->hasPermission('roles.manage'), 403);
        $this->validate(['roleName' => ['required', 'string', 'max:120']]);
        Role::create([
            'slug' => Str::slug($this->roleName),
            'name' => $this->roleName,
            'description' => $this->roleDescription ?: null,
            'is_system' => false,
        ]);
        $this->reset(['roleName', 'roleDescription']);
        session()->flash('msg', 'Role created.');
    }

    public function savePermissions(): void
    {
        abort_unless(auth()->user()?->hasPermission('roles.manage'), 403);
        if (! $this->selectedRoleId) {
            return;
        }
        $role = Role::findOrFail($this->selectedRoleId);
        $role->permissions()->sync($this->selectedPerms);
        AuditLog::record('role.permissions_updated', $role);
        session()->flash('msg', "Permissions updated for {$role->name}.");
    }

    public function render()
    {
        $customers = Order::query()
            ->select(
                'customer_phone',
                DB::raw('MAX(customer_name) as customer_name'),
                DB::raw('MAX(delivery_address) as last_address'),
                DB::raw('COUNT(*) as orders_count'),
                DB::raw('SUM(total) as total_spent')
            )
            ->where('is_incomplete', false)
            ->groupBy('customer_phone')
            ->orderByDesc('total_spent')
            ->limit(30)
            ->get();

        return view('livewire.admin.users-rbac-manager', [
            'users' => User::with('roles:id,name')->where('is_admin', true)->latest()->get(),
            'roles' => Role::withCount(['users', 'permissions'])->get(),
            'permissions' => Permission::orderBy('group')->orderBy('slug')->get()->groupBy('group'),
            'customers' => $customers,
        ]);
    }
}
