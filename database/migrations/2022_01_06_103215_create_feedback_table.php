<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeedbackTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_from');
            $table->string('experience', 255);
            $table->string('about_finder', 255);
            $table->string('about_partners', 255);
            $table->string('finder_result', 255);
            $table->string('about_chat', 255);
            $table->string('recommendation', 255);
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
        Schema::dropIfExists('feedback');
    }
}
