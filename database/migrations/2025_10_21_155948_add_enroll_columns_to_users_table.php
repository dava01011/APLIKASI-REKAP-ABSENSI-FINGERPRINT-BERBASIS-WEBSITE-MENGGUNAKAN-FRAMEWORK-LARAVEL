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
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('enroll_flag')->default(0)->after('NIS');
                $table->boolean('is_enrolled')->default(0)->after('enroll_flag');
            });
        }

        public function down(): void
        {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn(['enroll_flag', 'is_enrolled']);
            });
        }
};
