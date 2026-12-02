<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wiki_notes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug_key');
            $table->text('summary')->nullable();
            $table->string('source');
            $table->boolean('trusted')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wiki_notes');
    }
};
