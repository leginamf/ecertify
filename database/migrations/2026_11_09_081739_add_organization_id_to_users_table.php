<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('organization_name')->nullable()->after('email');
            $table->string('organization_address')->nullable()->after('organization_name');
            $table->string('organization_logo_path')->nullable()->after('organization_address');
            $table->string('default_signer_name')->nullable()->after('organization_logo_path');
            $table->string('default_signer_position')->nullable()->after('default_signer_name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'organization_name',
                'organization_address',
                'organization_logo_path',
                'default_signer_name',
                'default_signer_position',
            ]);
        });
    }
};