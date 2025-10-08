<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->text("caption");
            $table->string("cities")->nullable();
            $table->longText("content")->nullable();            
            $table->string("address")->nullable();
            $table->boolean("published")->default(false);
            $table->foreignId("category_id")->nullable();
            $table->foreignId("candidate_id")->nullable();
            $table->foreignId("user_id")->nullable();
            $table->foreignId("organization_id")->nullable();
            $table->string("type_contract")->nullable();
            $table->integer("duration")->nullable();
            $table->text("profil_search")->nullable();
            $table->string("work_mode")->nullable();
            $table->string("tjm")->nullable();
            $table->date("start")->nullable();
            $table->string("photo")->nullable();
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
        Schema::dropIfExists('offers');
    }
}
