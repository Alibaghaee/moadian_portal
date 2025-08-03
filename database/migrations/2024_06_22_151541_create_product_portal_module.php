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
        Schema::create('product_portals', function (Blueprint $table) {
            $table->id();
            $table->string('Sstt'); //شرح كالا/خدمت
            $table->string('Sstid'); ///شناسه كالا/خدمت
            $table->string('Mu'); ///واحد اندازه گیری
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_portals');
    }
};
