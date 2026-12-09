<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // আগের সব permission super-admin role-এ দিয়ে দেওয়া —
        // এরপর নতুন permission বানালেই AppServiceProvider-এর observer অটো দিয়ে দেবে
        if (! Schema::hasTable('roles') || ! Schema::hasTable('permissions')) {
            return;
        }

        try {
            $permissions = Permission::all();

            foreach (Role::where('name', 'super-admin')->get() as $role) {
                $role->givePermissionTo(
                    $permissions->where('guard_name', $role->guard_name)->all()
                );
            }
        } catch (\Throwable $e) {
            // Role/permission না থাকলে কিছু করবে না
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // একবার দেওয়া permission ফিরিয়ে নেওয়া হবে না
    }
};
