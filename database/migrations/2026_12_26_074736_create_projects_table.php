<?php

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('key', 20)->unique();
            $table->string('name');
            $table->text('objective');
            $table->unsignedInteger('team_size')->default(1);
            $table->unsignedInteger('duration_weeks')->default(1);
            $table->boolean('has_external_customer')->default(false);
            $table->boolean('has_contract')->default(false);
            $table->string('criticality')->default(ProjectCriticality::Low->value)->index();
            $table->string('profile')->default(ProjectProfile::Lite->value)->index();
            $table->string('status')->default(ProjectStatus::Draft->value)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
