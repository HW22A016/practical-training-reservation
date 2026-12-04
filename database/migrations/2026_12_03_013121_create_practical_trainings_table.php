<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('practical_trainings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('number_of_participants');
            $table->date('application_start_date');
            $table->date('application_end_date');
            $table->date('practical_trainings_start_date');
            $table->date('practical_trainings_end_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('practical_trainings');
    }
};
