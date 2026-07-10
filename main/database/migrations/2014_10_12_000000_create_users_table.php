<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('laravel_users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->string('name');
            $table->string('fname');
            $table->string('lname');
            $table->string('mname');
            $table->string('dob');
            $table->integer('currency_id')->index()->default('1');
            $table->string('phone');
            $table->string('mobile');
            $table->string('email')->unique();
            $table->string('type')->default('customer');
            $table->double('credit')->default(0);
            $table->string('password');
            $table->string('photo_id')->default(0);
            $table->integer('address_id')->default(0);
            $table->integer('is_active')->default(0);
            $table->rememberToken();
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
        Schema::dropIfExists('laravel_users');
    }
}
