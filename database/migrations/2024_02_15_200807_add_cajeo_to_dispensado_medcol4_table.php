<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCajeoToDispensadoMedcol4Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dispensado_medcol4', function (Blueprint $table) {
           $table->unsignedBigInteger('user_id')->nullable()->after('drogueria');
           $table->string('cajero')->nullable()->after('drogueria');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dispensado_medcol4', function (Blueprint $table) {
             $table->unsignedBigInteger('user_id');
             $table->string('cajero');
        });
    }
}
