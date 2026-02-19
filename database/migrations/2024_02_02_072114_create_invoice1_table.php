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
            Schema::create('invoice1', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('uid');
                $table->text('Description');
                $table->string('C_name');
                $table->date('date');
                $table->string('no');
                $table->string('purchase_order');
                $table->json('items'); 
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice1');
    }
};
