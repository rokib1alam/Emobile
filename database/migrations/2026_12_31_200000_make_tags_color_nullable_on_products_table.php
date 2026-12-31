<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Product form থেকে Tag field বাদ যাওয়ায় products.tags (ও color)
     * NOT NULL থাকলে নতুন product insert-এ 500 error আসত।
     * Live DB-তে column দুটো আগেই nullable করা হয়েছে — এই migration
     * code আর live মিলিয়ে রাখার জন্য। আগেই nullable থাকলেও
     * আবার চালালে error দেবে না।
     */
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        foreach (['tags', 'color'] as $column) {
            if (Schema::hasColumn('products', $column)) {
                DB::statement(
                    "ALTER TABLE `products` MODIFY `{$column}` VARCHAR(255) NULL"
                );
            }
        }
    }

    public function down(): void
    {
        // ফিরিয়ে NOT NULL করা হবে না — null মান থাকলে data নষ্ট/আটকে যেতে পারে।
    }
};
