<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchase_request_item_variation_option', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_request_item_id');
            $table->foreign('purchase_request_item_id', 'pr_item_varopt_pritem_fk')
            ->references('id')
            ->on('purchase_request_items')
            ->onDelete('cascade');

            $table->foreignId('variation_option_id')
            ->constrained('variation_options')
            ->onDelete('cascade')
            ->name('pr_item_varopt_varopt_fk');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_request_item_variation_option');
    }
};
