<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GeneralizedSearches extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('generalized_searches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_from');
            $table->string('content', 255);
            $table->timestamps();

            $table->foreign('user_from')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('generalized_searches');
    }
}
