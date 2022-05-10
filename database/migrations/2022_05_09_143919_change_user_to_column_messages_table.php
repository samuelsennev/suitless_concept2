<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign('user_to');
            $table->renameColumn('user_to', 'room_key');
            $table->foreign('room_key')->references('key')->on('chat_rooms')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('column_messages', function (Blueprint $table) {
            $table->dropForeign('room_key');
            $table->renameColumn('room_key', 'user_to');
            $table->foreign('user_to')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
