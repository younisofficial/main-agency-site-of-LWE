<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Calls booked through /book-a-call
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->string('token', 40)->unique();
            $table->dateTime('starts_at')->index();   // stored in UTC
            $table->dateTime('ends_at');
            $table->string('timezone', 64);           // visitor's time zone
            $table->string('name');
            $table->string('email');
            $table->string('company')->nullable();
            $table->string('country', 60)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('service', 80)->nullable();
            $table->text('topic')->nullable();
            $table->string('status', 20)->default('booked'); // booked | done | cancelled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
