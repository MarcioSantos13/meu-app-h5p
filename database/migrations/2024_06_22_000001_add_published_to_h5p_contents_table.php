<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('h5p_contents', 'published')) {
            Schema::table('h5p_contents', function (Blueprint $table) {
                $table->boolean('published')->default(true)->after('disable');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('h5p_contents', 'published')) {
            Schema::table('h5p_contents', function (Blueprint $table) {
                $table->dropColumn('published');
            });
        }
    }
};
