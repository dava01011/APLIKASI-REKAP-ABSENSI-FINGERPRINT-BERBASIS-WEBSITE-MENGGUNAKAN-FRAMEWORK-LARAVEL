<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    DB::statement("ALTER TABLE users CHANGE id_bot_tele enroll_id VARCHAR(100)");
}

public function down()
{
    DB::statement("ALTER TABLE users CHANGE enroll_id id_bot_tele VARCHAR(100)");
}

};
