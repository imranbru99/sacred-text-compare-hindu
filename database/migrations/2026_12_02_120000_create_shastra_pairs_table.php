<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shastra_pairs', function (Blueprint $table) {
            $table->id();
            $table->string('shloka_ref');
            $table->string('first_by');
            $table->string('second_by');
            $table->date('compared_on')->nullable();
            $table->string('difference');
            $table->boolean('teach')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shastra_pairs');
    }
};
