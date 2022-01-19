<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeLinkAndLinkStatusColumnInFriendLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('friend_links', function (Blueprint $table) {
            $table->dropColumn('link');
            $table->dropColumn('link_status');

            $table->string('url', 255)->after('user_from');
            $table->string('status', 5)->after('url');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('friend_links', function (Blueprint $table) {
            $table->dropColumn('url');
            $table->dropColumn('status');
        });
    }
}
