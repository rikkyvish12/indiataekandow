<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('elections')) {
            return;
        }

        Schema::create('elections', function (Blueprint $table) {
            $table->id();
            $table->string('term', 50)->default('2027 - 2031')->index();
            $table->string('category', 80)->default('Election Notice');
            $table->string('title', 255);
            $table->date('published_date')->nullable();
            $table->longText('description')->nullable();
            $table->string('document_file', 500)->nullable();
            $table->integer('display_order')->default(1);
            $table->boolean('is_active')->default(true)->index();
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
        Schema::dropIfExists('elections');
    }
}
