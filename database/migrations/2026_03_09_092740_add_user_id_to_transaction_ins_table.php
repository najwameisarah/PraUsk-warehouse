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
        Schema::table('transaction_ins', function (Blueprint $table) {
        $table->foreignId('user_id')->after('supplier_id')->constrained();
        $table->string('note')->nullable()->after('qty'); // Sekalian tambahin note biar gak error lagi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaction_ins', function (Blueprint $table) {
            //
        });
    }
};
