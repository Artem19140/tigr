<?php

use App\Models\TaskVariant;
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
        Schema::create('task_variant_versions', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(TaskVariant::class);
            $table->unsignedTinyInteger('mark');
            $table->json('content');

            $table->dateTime('valid_from');
            $table->dateTime('valid_to');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_variant_versions');
    }
};
