<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('business_name', 160);
            $table->string('email', 254)->index();
            $table->string('phone', 40);
            $table->string('service_interest', 50);
            $table->string('request_type', 30);
            $table->string('location', 160);
            $table->text('message');
            $table->timestamp('consented_at');
            $table->timestamp('confirmation_sent_at')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
