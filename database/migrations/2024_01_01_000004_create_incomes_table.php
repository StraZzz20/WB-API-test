<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncomesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->date('date')->index();
            $table->dateTime('lastChangeDate')->nullable();
            $table->string('supplierArticle')->nullable();
            $table->string('techSize')->nullable();
            $table->string('barcode')->nullable();
            $table->integer('quantity')->default(0);
            $table->decimal('totalPrice', 15, 2)->nullable();
            $table->dateTime('dateClose')->nullable();
            $table->string('warehouseName')->nullable();
            $table->string('nmId')->nullable();
            $table->string('giId')->nullable();
            $table->string('subject')->nullable();
            $table->string('category')->nullable();
            $table->string('brand')->nullable();
            $table->boolean('isSupply')->default(false);
            $table->boolean('isRealization')->default(false);
            $table->integer('incomeID')->nullable();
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
        Schema::dropIfExists('incomes');
    }
}

