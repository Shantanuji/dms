<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('delivery_number');
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->unsignedBigInteger('route_id')->nullable();
            $table->date('delivery_date')->nullable();
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('previous_due', 12, 2)->default(0);
            $table->text('instructions')->nullable();
            $table->string('status')->default('pending'); // pending, delivered, partially_delivered, not_delivered, rescheduled
            $table->text('remarks')->nullable();
            $table->string('photo_url')->nullable();
            $table->longText('signature_data')->nullable();
            $table->string('workflow_combination')->default('delivery_only'); // delivery_only, delivery_payment, delivery_payment_challan
            $table->boolean('otp_required')->default(false);
            $table->string('otp_code')->nullable();
            $table->string('challan_number')->nullable();
            $table->boolean('is_temporary')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
