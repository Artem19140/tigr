<?php

use App\Models\Block;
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
        Schema::create('block_versions', function (Blueprint $table) {
            $table->id();

            $table->unsignedTinyInteger('min_mark');
            $table->foreignIdFor(Block::class);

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
        Schema::dropIfExists('block_versions');
    }
};
