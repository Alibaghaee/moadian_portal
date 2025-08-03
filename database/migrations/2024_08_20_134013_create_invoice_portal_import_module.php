<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoice_portal_imports', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default('pending');
            $table->string('type')->default('bodies');
            $table->string('file');
            $table->unsignedBigInteger('invoice_portal_id')->nullable();
            $table->unsignedBigInteger('admin_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_portal_imports');
    }
};
