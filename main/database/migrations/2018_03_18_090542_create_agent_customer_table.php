<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgentCustomerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('laravel_agent_customers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('user_id');
            $table->integer('currency_id')->index()->default('1');
            $table->string('title');
            $table->string('name')->nullable();
            $table->string('fname');
            $table->string('mname');
            $table->string('lname');
            $table->string('dob');
            $table->string('email');
            $table->string('phone');
            $table->string('mobile');
            $table->string('postcode');
            $table->string('address');
            $table->integer('address_id');
            $table->string('photo_id');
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
        Schema::dropIfExists('laravel_agent_customer');
    }
}
