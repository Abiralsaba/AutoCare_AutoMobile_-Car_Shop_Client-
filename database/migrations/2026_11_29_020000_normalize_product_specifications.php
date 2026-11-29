<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('product_attributes')) {
            Schema::create('product_attributes', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->unique();
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('product_attribute_values', 'product_attribute_id')) {
            Schema::table('product_attribute_values', function (Blueprint $table) {
                $table->foreignId('product_attribute_id')->nullable()->constrained()->restrictOnDelete();
            });
        }

        if (Schema::hasColumn('product_attribute_values', 'name')) {
            DB::table('product_attribute_values')->select(['id', 'name'])->orderBy('id')->chunkById(250, function ($values) {
                foreach ($values as $value) {
                    DB::table('product_attributes')->insertOrIgnore(['name' => $value->name, 'created_at' => now(), 'updated_at' => now()]);
                    $attribute = DB::table('product_attributes')->where('name', $value->name)->value('id');
                    DB::table('product_attribute_values')->where('id', $value->id)->update(['product_attribute_id' => $attribute]);
                }
            });
        }

        if (! Schema::hasIndex('product_attribute_values', 'product_attribute_value_unique')) {
            Schema::table('product_attribute_values', function (Blueprint $table) {
                $table->unique(['product_id', 'product_attribute_id'], 'product_attribute_value_unique');
            });
        }

        if (Schema::hasIndex('product_attribute_values', 'product_attribute_values_product_id_name_unique')) {
            Schema::table('product_attribute_values', fn (Blueprint $table) => $table->dropUnique('product_attribute_values_product_id_name_unique'));
        }

        if (Schema::hasColumn('product_attribute_values', 'name')) {
            Schema::table('product_attribute_values', function (Blueprint $table) {
                $table->unsignedBigInteger('product_attribute_id')->nullable(false)->change();
                $table->dropColumn('name');
            });
        }

        if (! Schema::hasIndex('orders', ['status', 'id'])) {
            Schema::table('orders', fn (Blueprint $table) => $table->index(['status', 'id']));
        }
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $table) => $table->dropIndex(['status', 'id']));
        Schema::table('product_attribute_values', fn (Blueprint $table) => $table->string('name', 100)->nullable());
        DB::table('product_attribute_values')->select(['id', 'product_attribute_id'])->orderBy('id')->chunkById(250, function ($values) {
            foreach ($values as $value) {
                DB::table('product_attribute_values')->where('id', $value->id)->update([
                    'name' => DB::table('product_attributes')->where('id', $value->product_attribute_id)->value('name'),
                ]);
            }
        });
        Schema::table('product_attribute_values', function (Blueprint $table) {
            $table->string('name', 100)->nullable(false)->change();
            $table->unique(['product_id', 'name']);
            $table->dropUnique('product_attribute_value_unique');
            $table->dropConstrainedForeignId('product_attribute_id');
        });
        Schema::dropIfExists('product_attributes');
    }
};
