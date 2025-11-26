<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Orders', function (Blueprint $table) {
            $table->id();
            $table->date('date')->index();
            $table->dateTime('lastChangeDate')->nullable();
            $table->string('warehouseName')->nullable();
            $table->string('countryName')->nullable();
            $table->string('oblastOkrugName')->nullable();
            $table->string('regionName')->nullable();
            $table->string('supplierArticle')->nullable();
            $table->string('nmId')->nullable();
            $table->string('barcode')->nullable();
            $table->string('category')->nullable();
            $table->string('subject')->nullable();
            $table->string('brand')->nullable();
            $table->string('techSize')->nullable();
            $table->integer('incomeID')->nullable();
            $table->boolean('isSupply')->default(false);
            $table->boolean('isRealization')->default(false);
            $table->boolean('isCancel')->default(false);
            $table->dateTime('cancelDate')->nullable();
            $table->string('orderType')->nullable();
            $table->string('sticker')->nullable();
            $table->string('gNumber')->nullable();
            $table->string('srid')->nullable();
            $table->json('data')->nullable(); // Для хранения дополнительных полей
            $table->timestamps();
            
            $table->index(['date', 'nmId']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Orders');
    }
}

