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
        Schema::table('ideas', function (Blueprint $table) {
            $table->string('problem', 200)->nullable()->after('description');
            $table->string('solution', 200)->nullable()->after('problem');
            $table->string('market', 200)->nullable()->after('solution');
            $table->string('monetizing', 200)->nullable()->after('market');
            $table->string('dream_team', 200)->nullable()->after('monetizing');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ideas', function (Blueprint $table) {
            $table->dropColumn('problem');
            $table->dropColumn('solution');
            $table->dropColumn('market');
            $table->dropColumn('monetizing');
            $table->dropColumn('dream_team');
        });
    }
};
