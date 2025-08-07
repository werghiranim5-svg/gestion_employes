<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCongesTable extends Migration
{
    public function up()
    {
        Schema::create('conges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employe_id');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('type'); // ex: "congé payé", "maladie", etc.
            $table->string('statut')->default('en attente'); // ex: 'validé', 'refusé', 'en attente'
            $table->timestamps();

            $table->foreign('employe_id')->references('id')->on('employes')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('conges');
    }
}
