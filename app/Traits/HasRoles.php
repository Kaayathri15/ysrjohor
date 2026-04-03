<?php

namespace App\Traits;

trait HasRoles
{
    /**
     * Check if user has a specific role
     */
    public function hasRole(string $role): bool
    {
        return $this->role && $this->role->name === $role;
    }

    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->role && in_array($this->role->name, $roles);
    }

    /**
     * Check if user has a specific permission
     */
    public function hasPermission(string $permission): bool
    {
        if (!$this->role) {
            return false;
        }

        $permissions = $this->role->permissions ?? [];
        return in_array($permission, $permissions);
    }

    /**
     * Check if user has any of the given permissions
     */
    public function hasAnyPermission(array $permissions): bool
    {
        if (!$this->role) {
            return false;
        }

        $userPermissions = $this->role->permissions ?? [];
        return !empty(array_intersect($permissions, $userPermissions));
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is management
     */
    public function isManagement(): bool
    {
        return $this->hasRole('management');
    }

    /**
     * Check if user is donor
     */
    public function isDonor(): bool
    {
        return $this->hasRole('donor');
    }

    /**
     * Check if user can access admin panel
     */
    public function canAccessAdmin(): bool
    {
        return $this->hasAnyRole(['admin', 'management']);
    }

    /**
     * Check if user can manage donations
     */
    public function canManageDonations(): bool
    {
        return $this->hasAnyRole(['admin', 'management']);
    }

    /**
     * Check if user can manage campaigns
     */
    public function canManageCampaigns(): bool
    {
        return $this->hasAnyRole(['admin', 'management']);
    }

    /**
     * Check if user can manage donors
     */
    public function canManageDonors(): bool
    {
        return $this->hasAnyRole(['admin', 'management']);
    }

    /**
     * Check if user can manage content
     */
    public function canManageContent(): bool
    {
        return $this->hasAnyRole(['admin', 'management']);
    }

    /**
     * Check if user can manage volunteers
     */
    public function canManageVolunteers(): bool
    {
        return $this->hasAnyRole(['admin', 'management']);
    }

    /**
     * Check if user can view reports
     */
    public function canViewReports(): bool
    {
        return $this->hasAnyRole(['admin', 'management']);
    }

    /**
     * Get user's role name
     */
    public function getRoleName(): ?string
    {
        return $this->role?->name;
    }

    /**
     * Get user's role display name
     */
    public function getRoleDisplayName(): ?string
    {
        return $this->role?->display_name;
    }
}
