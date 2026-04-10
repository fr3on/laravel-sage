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
        Schema::create('sage_cache', function (Blueprint $table) {
            $table->id();
            // pgvector extension column (1536 is standard for OpenAI embeddings)
            // If postgres driver isn't used or pgvector not installed, this might fail,
            // but this is standard for standard pgvector setups.
            $table->vector('embedding', 1536)->nullable();
            
            $table->string('prompt_hash')->index();
            $table->longText('response_payload');
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sage_cache');
    }
};
