<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMoviesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            // $table->string('writer')->nullable();
            // $table->string('director')->nullable();
            // $table->string('actors')->nullable();
            $table->integer('year')->nullable();
            $table->integer('rating')->nullable();
            $table->integer('views')->default(0);
            $table->integer('country_id')->nullable();
            $table->string('poster_path')->nullable();
            $table->string('cover_path')->nullable();
            $table->string('movie_path')->nullable();
            $table->string('type')->nullable();
            $table->string('percent')->default(0);



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('movies');
    }
}
