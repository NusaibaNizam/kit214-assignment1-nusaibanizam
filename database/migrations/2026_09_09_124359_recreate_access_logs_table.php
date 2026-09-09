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
        Schema::create('access_logs', function (Blueprint $table) {
            $table->id();
            $table->timestamp('timestamp')->useCurrent();
            $table->string('ip', 45)->nullable();
            $table->string('url', 500)->nullable();
            $table->string('username', 60)->nullable();
            $table->boolean('allowed')->default(true);
            $table->string('method', 10)->nullable();
            $table->string('path', 500)->nullable();
            $table->string('route_name', 150)->nullable();
            $table->unsignedSmallInteger('status_code')->nullable();
            $table->string('event', 60)->nullable();
            $table->string('reason', 255)->nullable();
            $table->text('user_agent')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_logs');
    }
};
