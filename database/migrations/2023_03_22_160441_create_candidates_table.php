<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCandidatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->nullable();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('email');
            $table->string('phone');
            $table->text('experience')->nullable();
            $table->text('study')->nullable();
            $table->string('study_level')->nullable();
            $table->text('cv')->nullable();
            $table->string('tjm')->nullable();
            $table->string('city')->nullable();
            $table->string('language')->nullable();
            $table->date('start')->nullable();
            $table->date('fin')->nullable();
            $table->date('assignment_date')->nullable();
            $table->string('year_experience')->nullable();
            $table->string('status')->nullable();
            $table->string('current_position')->nullable();
            $table->foreignId("offer_id");
            $table->boolean('validate')->default(0);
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
        Schema::dropIfExists('candidates');
    }
}
