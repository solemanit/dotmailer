<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emails', function (Blueprint $table) {
            $table->id();
            $table->string('recipient_email');
            $table->string('recipient_name')->nullable();
            $table->string('subject');
            $table->text('body');
            $table->json('attachments')->nullable(); // Multiple files support
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();

            // Security and tracking fields
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->integer('resent_count')->default(0);

            $table->timestamps();

            // Indexes for better performance
            $table->index('status');
            $table->index('created_at');
            $table->index('recipient_email');
            $table->index('ip_address');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emails');
    }
};
