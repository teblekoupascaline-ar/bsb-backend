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
    $table->string('name'); // Nom de famille
    $table->string('prenom');
    $table->string('email')->unique();
    $table->string('password');
    $table->string('promotion'); // ex: 2010-2015
    $table->string('telephone')->nullable();
    $table->string('photo_profil')->default('default.png');
    $table->enum('statut', ['actif', 'inactif'])->default('actif');
    $table->enum('role', ['membre', 'admin'])->default('membre');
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
