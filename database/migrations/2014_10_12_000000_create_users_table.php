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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('firstname');
            $table->string('city')->nullable();
            $table->string('email')->unique();
            $table->boolean("verified")->default(false);
            $table->string('phone')->unique()->nullable();
            $table->enum('type', ['super_admin', 'admin', 'user'])->default("user");
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->integer('created_by')->nullable();            
            $table->string("status")->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('users');
    }
}
