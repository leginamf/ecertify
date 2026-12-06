<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificate_batches', function (Blueprint $table) {
            $table->string('document_code', 30)->nullable()->after('template');
            $table->string('organizer_code', 40)->nullable()->after('organization_name');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->json('custom_data')->nullable()->after('institution');
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn('custom_data');
        });

        Schema::table('certificate_batches', function (Blueprint $table) {
            $table->dropColumn(['document_code', 'organizer_code']);
        });
    }
};
