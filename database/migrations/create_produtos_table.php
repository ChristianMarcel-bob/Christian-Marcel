<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\database\Schema;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {


        Schema::create('produtos', function (Blueprint $table) {

            $table->id();
            $table->string('nome', 100)->nullable();
            $table->decimal('preco', 10, 2);
            $table->interger('quantidade')->default(10);
            $table->timestamps();
        });
    }

    public function down(): void
    {

        Schema::dropifExists('produtos');
    }
};
