<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'organization_logos')) {
                $table->json('organization_logos')->nullable()->after('organization_logo_path');
            }
        });

        Schema::table('certificate_batches', function (Blueprint $table) {
            if (!Schema::hasColumn('certificate_batches', 'organization_logos')) {
                $table->json('organization_logos')->nullable()->after('signature_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'organization_logos')) {
                $table->dropColumn('organization_logos');
            }
        });

        Schema::table('certificate_batches', function (Blueprint $table) {
            if (Schema::hasColumn('certificate_batches', 'organization_logos')) {
                $table->dropColumn('organization_logos');
            }
        });
    }
};
