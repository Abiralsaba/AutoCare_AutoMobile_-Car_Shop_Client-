<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_images', fn (Blueprint $table) => $table->index(['product_id', 'position', 'id'], 'product_images_cover_index'));
        Schema::table('product_categories', fn (Blueprint $table) => $table->index(['category_id', 'product_id'], 'product_categories_category_index'));
        Schema::table('order_items', fn (Blueprint $table) => $table->index(['product_id', 'order_id'], 'order_items_product_order_index'));
        Schema::table('product_fitments', fn (Blueprint $table) => $table->index(['product_id', 'status', 'vehicle_variant_id'], 'product_fitments_lookup_index'));
        Schema::table('orders', fn (Blueprint $table) => $table->index('phone', 'orders_phone_index'));
        Schema::table('audit_logs', fn (Blueprint $table) => $table->index(['entity', 'entity_id'], 'audit_logs_entity_index'));
        Schema::table('service_bookings', fn (Blueprint $table) => $table->index('status', 'service_bookings_status_index'));
        Schema::table('quotation_requests', fn (Blueprint $table) => $table->index('status', 'quotation_requests_status_index'));
        Schema::table('contact_messages', fn (Blueprint $table) => $table->index('status', 'contact_messages_status_index'));
    }

    public function down(): void
    {
        Schema::table('contact_messages', fn (Blueprint $table) => $table->dropIndex('contact_messages_status_index'));
        Schema::table('quotation_requests', fn (Blueprint $table) => $table->dropIndex('quotation_requests_status_index'));
        Schema::table('service_bookings', fn (Blueprint $table) => $table->dropIndex('service_bookings_status_index'));
        Schema::table('audit_logs', fn (Blueprint $table) => $table->dropIndex('audit_logs_entity_index'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropIndex('orders_phone_index'));
        Schema::table('product_fitments', fn (Blueprint $table) => $table->dropIndex('product_fitments_lookup_index'));
        Schema::table('order_items', fn (Blueprint $table) => $table->dropIndex('order_items_product_order_index'));
        Schema::table('product_categories', fn (Blueprint $table) => $table->dropIndex('product_categories_category_index'));
        Schema::table('product_images', fn (Blueprint $table) => $table->dropIndex('product_images_cover_index'));
    }
};
