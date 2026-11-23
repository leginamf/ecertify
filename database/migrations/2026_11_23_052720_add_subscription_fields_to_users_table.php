<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('free_quota_limit')->default(5)->after('role');
            $table->unsignedInteger('paid_quota')->default(0)->after('free_quota_limit');
            $table->boolean('is_subscribed')->default(false)->after('paid_quota');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['free_quota_limit', 'paid_quota', 'is_subscribed']);
        });
    }
};