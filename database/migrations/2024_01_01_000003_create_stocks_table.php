<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->dateTime('lastChangeDate')->index();
            $table->string('supplierArticle')->nullable();
            $table->string('techSize')->nullable();
            $table->string('barcode')->nullable();
            $table->integer('quantity')->default(0);
            $table->boolean('isSupply')->default(false);
            $table->boolean('isRealization')->default(false);
            $table->integer('quantityFull')->default(0);
            $table->string('warehouseName')->nullable();
            $table->integer('inWayToClient')->default(0);
            $table->integer('inWayFromClient')->default(0);
            $table->string('nmId')->nullable();
            $table->string('subject')->nullable();
            $table->string('category')->nullable();
            $table->integer('daysOnSite')->default(0);
            $table->string('brand')->nullable();
            $table->string('SCCode')->nullable();
            $table->decimal('Price', 15, 2)->nullable();
            $table->integer('Discount')->nullable();
            $table->json('data')->nullable(); // Для хранения дополнительных полей
            $table->timestamps();
            
            $table->index(['lastChangeDate', 'nmId']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stocks');
    }
}

