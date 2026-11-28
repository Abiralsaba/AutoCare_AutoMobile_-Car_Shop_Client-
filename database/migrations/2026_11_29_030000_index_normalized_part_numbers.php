<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_part_numbers', function (Blueprint $table) {
            $table->string('normalized_number', 100)->storedAs("UPPER(REPLACE(REPLACE(REPLACE(REPLACE(number, ' ', ''), '-', ''), '/', ''), '.', ''))");
            $table->index(['normalized_number', 'product_id'], 'product_part_normalized_index');
        });
    }

    public function down(): void
    {
        Schema::table('product_part_numbers', fn (Blueprint $table) => $table->dropIndex('product_part_normalized_index'));
        Schema::table('product_part_numbers', fn (Blueprint $table) => $table->dropColumn('normalized_number'));
    }
};
