<?php

use App\Models\Admin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // প্রোফাইল/পাসওয়ার্ড বদলালে updateAdmin() is_approved null করে দিত,
        // তাই যেসব super-admin-এর approve নষ্ট হয়ে গেছে তাদের একবারে ঠিক করে দেওয়া —
        // এরপর আর ডাটাবেজে গিয়ে ১ করতে হবে না
        if (! Schema::hasTable('admins')) {
            return;
        }

        try {
            $superAdminIds = Admin::role('super-admin')->pluck('id');

            Admin::whereIn('id', $superAdminIds)
                ->where(function ($query) {
                    $query->whereNull('is_approved')->orWhere('is_approved', 0);
                })
                ->update(['is_approved' => 1]);
        } catch (\Throwable $e) {
            // Role/permission টেবিল না থাকলে কিছু করবে না
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Approve ফিরিয়ে নেওয়া হবে না
    }
};
