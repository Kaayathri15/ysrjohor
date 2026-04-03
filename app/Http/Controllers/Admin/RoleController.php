<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoleController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $roles = Role::paginate(6);
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $availablePermissions = $this->getAvailablePermissions();
        return view('admin.roles.create', compact('availablePermissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoleRequest $request): RedirectResponse
    {
        Role::create([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description,
            'permissions' => $request->permissions ?? [],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role): View
    {
        return view('admin.roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role): View
    {
        $availablePermissions = $this->getAvailablePermissions();
        return view('admin.roles.edit', compact('role', 'availablePermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $role->update([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description,
            'permissions' => $request->permissions ?? [],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role): RedirectResponse
    {
        // Check if role is being used by any users
        if ($role->users()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete role that is assigned to users.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role deleted successfully.');
    }

    /**
     * Get available permissions for the system.
     *
     * @return array<string, string>
     */
    private function getAvailablePermissions(): array
    {
        return [
            'users.manage' => 'Manage Users',
            'roles.manage' => 'Manage Roles',
            'campaigns.manage' => 'Manage Campaigns',
            'donors.manage' => 'Manage Donors',
            'donations.manage' => 'Manage Donations',
            'events.manage' => 'Manage Events',
            // removed volunteers.manage (volunteer role deprecated)
            'blog.manage' => 'Manage Blog',
            'pages.manage' => 'Manage Pages',
            'documents.manage' => 'Manage Documents',
            'reports.view' => 'View Reports',
            'settings.manage' => 'Manage Settings',
            'email_templates.manage' => 'Manage Email Templates',
            'contact_messages.manage' => 'Manage Contact Messages',
            'users.view' => 'View Users',
            'donors.view' => 'View Donors',
            'events.view' => 'View Events',
            // removed volunteers.view (volunteer role deprecated)
            'blog.view' => 'View Blog',
            'pages.view' => 'View Pages',
            'documents.view' => 'View Documents',
        ];
    }
}
