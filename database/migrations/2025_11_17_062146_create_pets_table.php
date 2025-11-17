<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('pets', function (Blueprint $table) {
        $table->id();
        $table->foreignId('owner_id')->constrained()->onDelete('cascade');
        $table->string('registration_code')->unique();
        $table->string('name');
        $table->string('type'); 
        $table->integer('age_in_years'); 
        $table->decimal('weight_in_kg', 5, 2);
        $table->timestamps();
        $table->unique(['owner_id', 'name', 'type']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
