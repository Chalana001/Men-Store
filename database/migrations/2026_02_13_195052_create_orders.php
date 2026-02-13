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
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                
                $table->string('billing_name');
                $table->string('billing_email');
                $table->string('billing_phone');
                $table->text('billing_address');
                $table->string('billing_city');
                
                $table->decimal('total_price', 10, 2);
                $table->string('payment_method')->default('cod');
                $table->string('status')->default('pending');
                
                $table->string('tracking_no')->unique();
                $table->text('notes')->nullable();
                
                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
