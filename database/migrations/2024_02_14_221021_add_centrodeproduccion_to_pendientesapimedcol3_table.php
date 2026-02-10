<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCentrodeproduccionToPendientesapimedcol3Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pendiente_api_medcol3', function (Blueprint $table) {
             $table->string('centroproduccion')->nullable()->after('factura_entrega');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pendiente_api_medcol3', function (Blueprint $table) {
             $table->string('centroproduccion');
        });
    }
}
