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
        Schema::create('customer_portals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('Tob')->nullable(); ///نوع شخص خریدار
            $table->string('Bid')->nullable(); ///شماره/شناسه ملی/شناسه مشاركت مدنی/كد فراگیر خریدار
            $table->string('Tinb')->nullable(); ///شماره اقتصادی خریدار
            $table->string('Bpc')->nullable(); ///كد پستی خریدار

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_portals');
    }
};
