<?php

use App\Enums\BriefOrigin;
use App\Enums\BriefStatus;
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
        Schema::create('briefs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->text('context');
            $table->json('user_stories');
            $table->json('modalites');
            $table->json('livrables');
            $table->json('criteres_performance');
            $table->text('modalites_evaluation');
            $table->json('competences');
            $table->string('status', 20)->default(BriefStatus::Draft->value)->index();
            $table->string('origin', 20)->default(BriefOrigin::Human->value)->index();
            $table->json('sources');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('briefs');
    }
};
