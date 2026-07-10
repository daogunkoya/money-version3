<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('laravel_commissions', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->index()->default('0');
            $table->integer('currency_id')->index()->default('1');
            $table->string('start_from');
            $table->string('end_at');
            $table->string('value');
            $table->string('agent_quota')->default('50');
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
        Schema::dropIfExists('laravel_commissions');
    }
}
