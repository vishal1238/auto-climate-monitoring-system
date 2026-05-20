<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cookie_consents', function (Blueprint $table) {
            // Remove snapshot columns; keep user_id for identification.
            if (Schema::hasColumn('cookie_consents', 'user_name')) {
                $table->dropColumn('user_name');
            }
            if (Schema::hasColumn('cookie_consents', 'user_email')) {
                $table->dropColumn('user_email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cookie_consents', function (Blueprint $table) {
            $table->string('user_name')->nullable()->after('user_id');
            $table->string('user_email')->nullable()->after('user_name');
        });
    }
};

