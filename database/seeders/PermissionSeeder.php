<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

/**
 * Seeds the access map. Permission names are matched literally against the
 * `can:` middleware in routes/web.php, so they are edited in both places or
 * neither.
 */
class PermissionSeeder extends Seeder
{
    private const PERMISSIONS = [
        'Master Data' => [
            'item.view' => 'Melihat daftar barang',
            'item.manage' => 'Menambah, mengubah, dan mengarsipkan barang',
            'vendor.view' => 'Melihat daftar vendor',
            'vendor.manage' => 'Menambah, mengubah, dan mengarsipkan vendor',
            'customer.view' => 'Melihat daftar pelanggan',
            'customer.manage' => 'Menambah, mengubah, dan mengarsipkan pelanggan',
        ],
        'Pembelian' => [
            'purchase-order.view' => 'Melihat purchase order',
            'purchase-order.manage' => 'Membuat, mengubah, dan mengarsipkan purchase order',
        ],
        'Penjualan' => [
            'sales-order.view' => 'Melihat sales order',
            'sales-order.manage' => 'Membuat, mengubah, dan mengarsipkan sales order',
            'payment.view' => 'Melihat transaksi pembayaran',
            'payment.manage' => 'Membuat permintaan pembayaran dan memperbarui statusnya',
        ],
        'Pengaturan' => [
            'user.view' => 'Melihat daftar pengguna',
            'user.manage' => 'Menambah, mengubah, dan mengarsipkan pengguna',
            'role.view' => 'Melihat daftar peran',
            'role.manage' => 'Membuat dan mengubah peran beserta hak aksesnya',
        ],
    ];

    private const ROLE_PERMISSIONS = [
        'Staf Pembelian' => [
            'item.view', 'vendor.view', 'vendor.manage',
            'purchase-order.view', 'purchase-order.manage',
        ],
        'Staf Penjualan' => [
            'item.view', 'customer.view', 'customer.manage',
            'sales-order.view', 'sales-order.manage',
            'payment.view', 'payment.manage',
        ],
    ];

    public function run(): void
    {
        $permissionIds = $this->seedPermissions();

        $administrator = Role::updateOrCreate(
            ['role_name' => 'Administrator'],
            ['description' => 'Akses penuh ke seluruh menu.']
        );
        $administrator->permissions()->sync($permissionIds->values());

        foreach (self::ROLE_PERMISSIONS as $roleName => $grantedNames) {
            $role = Role::updateOrCreate(
                ['role_name' => $roleName],
                ['description' => 'Akses terbatas sesuai siklus dokumen yang ditangani.']
            );
            $role->permissions()->sync($permissionIds->only($grantedNames)->values());
        }

        User::updateOrCreate(
            ['email' => 'admin@kyklos.test'],
            [
                'full_name' => 'Administrator Kyklos',
                'password' => 'rahasia123',
                'id_role' => $administrator->id_role,
            ]
        );
    }

    /** @return Collection<string, int> keyed by permission name */
    private function seedPermissions(): Collection
    {
        foreach (self::PERMISSIONS as $group => $permissions) {
            foreach ($permissions as $name => $description) {
                Permission::updateOrCreate(
                    ['permission_name' => $name],
                    ['permission_group' => $group, 'description' => $description]
                );
            }
        }

        return Permission::pluck('id_permission', 'permission_name');
    }
}
