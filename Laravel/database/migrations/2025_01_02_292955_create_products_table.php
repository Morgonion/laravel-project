<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('categories');
            $table->string('name');
            $table->string('slug')->nullable()->unique();
            $table->string('brand');
            $table->string('form');
            $table->string('dosage');
            $table->date('expiration_date')->nullable();
            $table->integer('inside');
            $table->string('manufacturer');
            $table->string('country_manufacturer');
            $table->string('active_substance');
            $table->string('instruction');
            $table->string('contraindications');
            $table->text('description')->nullable();
            $table->decimal('price', 10);
            $table->string('image')->nullable();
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
        Schema::dropIfExists('products');
    }
}