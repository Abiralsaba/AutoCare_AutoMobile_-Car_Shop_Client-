<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 24)->default('customer')->index();
            $table->string('phone', 30)->nullable();
        });

        foreach (['brands', 'categories', 'vehicle_makes'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->string('name', 120);
                $table->string('slug', 120)->unique();
                if ($name === 'categories') {
                    $table->foreignId('parent_id')->nullable()->constrained('categories')->restrictOnDelete();
                    $table->string('icon', 32)->default('package');
                }
                $table->timestamps();
            });
        }

        Schema::create('vehicle_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_make_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->string('slug', 120);
            $table->unique(['vehicle_make_id', 'slug']);
            $table->timestamps();
        });

        Schema::create('vehicle_generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_model_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->unsignedSmallInteger('year_from');
            $table->unsignedSmallInteger('year_to')->nullable();
            $table->index(['vehicle_model_id', 'year_from', 'year_to'], 'vehicle_generation_years');
            $table->timestamps();
        });

        Schema::create('vehicle_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_generation_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->string('engine_code', 64)->nullable();
            $table->string('chassis_code', 64)->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 180);
            $table->string('slug', 180)->unique();
            $table->string('sku', 80)->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price_minor');
            $table->unsignedInteger('stock')->default(0);
            $table->string('condition', 24)->default('new');
            $table->string('authenticity', 24)->default('unverified');
            $table->boolean('universal')->default(false);
            $table->boolean('is_offer')->default(false);
            $table->string('warranty')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->index(['published_at', 'price_minor']);
            $table->index(['brand_id', 'published_at']);
            $table->timestamps();
        });

        Schema::create('product_categories', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->primary(['product_id', 'category_id']);
        });

        foreach (['product_images', 'product_part_numbers', 'product_attribute_values', 'product_fitments'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                match ($name) {
                    'product_images' => $this->image($table),
                    'product_part_numbers' => $this->partNumber($table),
                    'product_attribute_values' => $this->attributeValue($table),
                    'product_fitments' => $this->fitment($table),
                };
                $table->timestamps();
            });
        }

        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->cascadeOnDelete();
            $table->char('guest_key', 64)->nullable()->unique();
            $table->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('quantity');
            $table->unique(['cart_id', 'product_id']);
        });

        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
        });

        Schema::create('wishlist_items', function (Blueprint $table) {
            $table->foreignId('wishlist_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->primary(['wishlist_id', 'product_id']);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference', 40)->unique();
            $table->char('checkout_key', 64)->unique();
            $table->string('status', 24)->default('pending');
            $table->string('name', 120);
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->text('address');
            $table->unsignedBigInteger('subtotal_minor');
            $table->unsignedBigInteger('shipping_minor');
            $table->unsignedBigInteger('total_minor');
            $table->char('currency', 3)->default('BDT');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->restrictOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 180);
            $table->string('sku', 80);
            $table->unsignedBigInteger('unit_price_minor');
            $table->unsignedSmallInteger('quantity');
        });

        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->restrictOnDelete();
            $table->integer('delta');
            $table->string('reason', 100);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->restrictOnDelete();
            $table->string('method', 32);
            $table->string('status', 24)->default('pending');
            $table->unsignedBigInteger('amount_minor');
            $table->string('external_reference')->nullable();
            $table->timestamps();
        });

        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label', 40);
            $table->text('address');
            $table->timestamps();
        });

        Schema::create('customer_vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('label', 120);
            $table->unsignedSmallInteger('year')->nullable();
            $table->timestamps();
        });

        Schema::create('workshop_services', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->string('icon', 32)->default('wrench');
            $table->text('description');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('service_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_service_id')->constrained()->restrictOnDelete();
            $table->string('reference', 40)->unique();
            $table->char('request_key', 64)->unique();
            $table->string('status', 24)->default('pending');
            $this->contact($table);
            $this->vehicle($table);
            $table->date('preferred_date');
            $table->time('preferred_time')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('consent')->default(false);
            $table->timestamps();
        });

        Schema::create('quotation_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();
            $table->char('request_key', 64)->unique();
            $table->string('status', 24)->default('pending');
            $this->contact($table);
            $this->vehicle($table);
            $table->text('notes');
            $table->boolean('consent')->default(false);
            $table->timestamps();
        });

        foreach (['order_status_histories' => 'orders', 'booking_status_histories' => 'service_bookings'] as $name => $parent) {
            Schema::create($name, function (Blueprint $table) use ($parent) {
                $table->id();
                $table->foreignId($parent === 'orders' ? 'order_id' : 'service_booking_id')->constrained($parent)->restrictOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('status', 24);
                $table->timestamp('created_at')->useCurrent();
            });
        }

        Schema::create('quotation_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_request_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('mime', 60);
            $table->unsignedInteger('size');
        });

        Schema::create('workshop_projects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->text('description');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('project_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_project_id')->constrained()->cascadeOnDelete();
            $this->image($table);
            $table->string('stage', 24)->default('gallery');
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $this->contact($table);
            $table->text('message');
            $table->string('status', 24)->default('new');
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 100);
            $table->string('entity', 100);
            $table->unsignedBigInteger('entity_id');
            $table->json('changes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        foreach ([
            'audit_logs', 'contact_messages', 'site_settings', 'project_images', 'workshop_projects',
            'quotation_attachments', 'booking_status_histories', 'order_status_histories',
            'quotation_requests', 'service_bookings', 'workshop_services', 'customer_vehicles',
            'addresses', 'payments', 'inventory_movements', 'order_items', 'orders',
            'wishlist_items', 'wishlists', 'cart_items', 'carts', 'product_fitments',
            'product_attribute_values', 'product_part_numbers', 'product_images', 'product_categories',
            'products', 'vehicle_variants', 'vehicle_generations', 'vehicle_models', 'vehicle_makes', 'categories', 'brands',
        ] as $name) {
            Schema::dropIfExists($name);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn(['role', 'phone']);
        });
    }

    private function image(Blueprint $table): void
    {
        $table->string('path');
        $table->string('alt')->nullable();
        $table->unsignedSmallInteger('position')->default(0);
    }

    private function partNumber(Blueprint $table): void
    {
        $table->string('number', 100)->index();
        $table->string('type', 24);
        $table->unique(['product_id', 'number', 'type'], 'product_part_number_unique');
    }

    private function attributeValue(Blueprint $table): void
    {
        $table->string('name', 100);
        $table->string('value');
        $table->unique(['product_id', 'name']);
    }

    private function fitment(Blueprint $table): void
    {
        $table->foreignId('vehicle_variant_id')->constrained()->restrictOnDelete();
        $table->string('status', 24);
        $table->string('source');
        $table->unique(['product_id', 'vehicle_variant_id'], 'product_vehicle_unique');
        $table->index(['vehicle_variant_id', 'status'], 'vehicle_fitment_status');
    }

    private function contact(Blueprint $table): void
    {
        $table->string('name', 120);
        $table->string('phone', 30);
        $table->string('email')->nullable();
    }

    private function vehicle(Blueprint $table): void
    {
        $table->string('vehicle', 120);
        $table->unsignedSmallInteger('vehicle_year')->nullable();
    }
};
