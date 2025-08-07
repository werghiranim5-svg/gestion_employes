<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployesTable extends Migration
{
    public function up()
    {
        Schema::create('employes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('poste');
            $table->decimal('salaire', 10, 2);
            $table->date('date_embauche');
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();

            // Clé étrangère vers managers (si table managers existe)
            $table->foreign('manager_id')->references('id')->on('managers')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('employes');
    }
}
