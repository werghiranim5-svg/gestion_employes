<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRoleToEmployesTable extends Migration
{
    public function up()
    {
        Schema::table('employes', function (Blueprint $table) {
            $table->string('role')->default('employe'); // valeur par défaut
        });
    }

    public function down()
    {
        Schema::table('employes', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
}

