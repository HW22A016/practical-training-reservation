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
        Schema::create('practical_training_dates', function (Blueprint $table) {
            $table->id();
            // practical_trainingのidを結ぶ　親が消えたら自動で削除
            $table->foreignId('practical_training_id')->constrained('practical_trainings')->cascadeOnDelete();
            // 参加者が削除されたときnullを割り当てる
            $table->foreignId('participant_id')->nullable()->constrained('participants')->nullOnDelete();
            $table->date('training_date');
            $table->timestamps();

            $table->unique(['practical_training_id', 'participant_id', 'training_date'], 'unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('practical_training_dates');
    }
};
