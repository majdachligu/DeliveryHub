<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();

            $table->string('tracking_number')->unique();

            $table->string('sender_name');
            $table->string('sender_phone');

            $table->string('receiver_name');
            $table->string('receiver_phone');

            $table->text('pickup_address');
            $table->text('delivery_address');

            $table->decimal('price', 10, 2)->default(0);

            $table->enum('status', [
                'pending',
                'assigned',
                'in_transit',
                'delivered',
                'cancelled'
            ])->default('pending');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
