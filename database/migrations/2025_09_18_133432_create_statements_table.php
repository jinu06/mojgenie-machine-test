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
        Schema::create('statements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['credit', 'debit'])->index();
            $table->enum('reference', ['deposit', 'withdraw', 'transfer'])->index();
            $table->decimal('amount', 12, 2);
            $table->decimal('balance_after', 12, 2); // user balance after this tx
            $table->foreignId('counterparty_id')->nullable()
                ->constrained('users')->nullOnDelete(); // for transfer
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statements');
    }
};
