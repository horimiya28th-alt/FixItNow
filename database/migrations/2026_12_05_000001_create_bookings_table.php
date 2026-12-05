<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services');
            $table->dateTime('scheduled_at');
            $table->string('address', 255);
            $table->text('description');
            // pending | accepted | confirmed | completed | declined | cancelled | expired
            $table->string('status', 20)->default('pending');
            $table->decimal('total_amount', 10, 2);   // PHP, copied from the service price
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['service_id', 'scheduled_at']);   // schedule conflict checks
            $table->index(['customer_id', 'status']);        // "My bookings" filter
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
