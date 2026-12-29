<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index(['publication_status', 'published_at'], 'idx_products_pub_status_pub_at');
            $table->index('status', 'idx_products_status');
            $table->index('condition', 'idx_products_condition');
            $table->index('price', 'idx_products_price');
            $table->index('views_count', 'idx_products_views_count');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index('status', 'idx_orders_status');
            $table->index('created_at', 'idx_orders_created_at');
            $table->index(['status', 'created_at'], 'idx_orders_status_created_at');
        });

        Schema::table('vendor_orders', function (Blueprint $table) {
            $table->index(['vendor_id', 'status'], 'idx_vendor_orders_vendor_status');
            $table->index(['vendor_id', 'created_at'], 'idx_vendor_orders_vendor_created_at');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'idx_reviews_status_created_at');
            $table->index(['reviewable_type', 'reviewable_id', 'status'], 'idx_reviews_type_id_status');
        });

        Schema::table('user_verifications', function (Blueprint $table) {
            $table->index('status', 'idx_user_verifications_status');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_pub_status_pub_at');
            $table->dropIndex('idx_products_status');
            $table->dropIndex('idx_products_condition');
            $table->dropIndex('idx_products_price');
            $table->dropIndex('idx_products_views_count');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_orders_status');
            $table->dropIndex('idx_orders_created_at');
            $table->dropIndex('idx_orders_status_created_at');
        });

        Schema::table('vendor_orders', function (Blueprint $table) {
            $table->dropIndex('idx_vendor_orders_vendor_status');
            $table->dropIndex('idx_vendor_orders_vendor_created_at');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex('idx_reviews_status_created_at');
            $table->dropIndex('idx_reviews_type_id_status');
        });

        Schema::table('user_verifications', function (Blueprint $table) {
            $table->dropIndex('idx_user_verifications_status');
        });
    }
};
