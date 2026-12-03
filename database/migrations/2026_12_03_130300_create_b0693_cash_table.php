<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0693_cash', function (Blueprint $table) {
            $table->id();
            $table->string('payer_name');
            $table->date('due_on')->nullable();
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->string('method_name');
            $table->date('chase_on')->nullable();
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0693_cash');
    }
};
