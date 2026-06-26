<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateH5pLibrariesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('h5p_libraries')) {
            return;
        }

        Schema::create('h5p_libraries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->timestamps();
            $table->string('name', 127);
            $table->string('title');
            $table->bigInteger('major_version')->unsigned();
            $table->bigInteger('minor_version')->unsigned();
            $table->bigInteger('patch_version')->unsigned();
            $table->bigInteger('runnable')->unsigned()->index('h5p_libraries_runnable_index');
            $table->integer('restricted')->unsigned()->default(0);
            $table->bigInteger('fullscreen')->unsigned();
            $table->string('embed_types');
            $table->text('preloaded_js', 65535)->nullable();
            $table->text('preloaded_css', 65535)->nullable();
            $table->text('drop_library_css', 65535)->nullable();
            $table->text('semantics', 65535);
            $table->string('tutorial_url', 1023);
            $table->integer('has_icon')->unsigned()->default(0);
            $table->index(['name', 'major_version', 'minor_version', 'patch_version'], 'h5p_libraries_name_version_index');
        });
    }

    public function down()
    {
        Schema::drop('h5p_libraries');
    }
}
