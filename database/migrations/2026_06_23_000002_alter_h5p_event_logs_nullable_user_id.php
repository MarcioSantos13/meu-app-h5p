<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('h5p_event_logs', function (Blueprint $table) {
            $table->string('user_id')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('h5p_event_logs', function (Blueprint $table) {
            $table->string('user_id')->nullable(false)->change();
        });
    }
};
