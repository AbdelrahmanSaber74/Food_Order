<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->index('status');
            $table->index('user_id');
            $table->index('restaurant_id');
            $table->index('driver_id');
            $table->index('created_at');
            $table->index('order_date');
        });

        Schema::table('foods', function (Blueprint $table) {
            $table->index('active');
            $table->index('featured');
            $table->index('category_id');
            $table->index('restaurant_id');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->index('active');
            $table->index('featured');
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->index('active');
            $table->index('expiry_date');
        });

        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->index('user_id');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('food_id');
            $table->index('restaurant_id');
        });

        Schema::table('favorites', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('food_id');
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->index('user_id');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index(['model_type', 'model_id', 'created_at']);
        });

        Schema::table('support_tickets', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['restaurant_id']);
            $table->dropIndex(['driver_id']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['order_date']);
        });

        Schema::table('foods', function (Blueprint $table) {
            $table->dropIndex(['active']);
            $table->dropIndex(['featured']);
            $table->dropIndex(['category_id']);
            $table->dropIndex(['restaurant_id']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex(['active']);
            $table->dropIndex(['featured']);
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->dropIndex(['active']);
            $table->dropIndex(['expiry_date']);
        });

        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['food_id']);
            $table->dropIndex(['restaurant_id']);
        });

        Schema::table('favorites', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['food_id']);
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex(['model_type', 'model_id', 'created_at']);
        });

        Schema::table('support_tickets', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['order_id']);
        });
    }
};
