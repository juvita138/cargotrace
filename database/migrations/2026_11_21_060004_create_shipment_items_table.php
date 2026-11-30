<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->string('description');
            $table->integer('quantity')->default(1);
            $table->string('unit')->default('cartons');
            $table->decimal('weight_kg', 10, 2)->default(0);
            $table->string('dimensions')->nullable(); // e.g. "120x80x100 cm"
            $table->string('hs_code')->nullable(); // Harmonized System tariff code
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_items');
    }
};

