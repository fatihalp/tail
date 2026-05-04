<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('headscale_users', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('name')->unique();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('headscale_devices', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('name');
            $table->string('owner_name')->nullable()->index();
            $table->json('ip_addresses')->nullable();
            $table->string('os')->nullable();
            $table->string('os_version')->nullable();
            $table->json('tags')->nullable();
            $table->timestamp('last_seen')->nullable();
            $table->timestamp('expiry')->nullable();
            $table->boolean('is_online')->default(false);
            $table->boolean('is_expired')->default(false);
            $table->json('raw')->nullable();
            $table->timestamp('synced_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('cache', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('headscale_devices');
        Schema::dropIfExists('headscale_users');
    }
};
