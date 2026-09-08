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
            $table->string('ip', 45);                          // 45 chars = full IPv6
            $table->string('url', 500);
            $table->string('username', 60)->nullable();        // anon = NULL
            $table->boolean('allowed');
            $table->index('ip');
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
