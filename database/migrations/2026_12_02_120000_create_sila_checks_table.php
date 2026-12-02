<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sila_checks', function (Blueprint $table) {
            $table->id();
            $table->string('training_name');
            $table->date('checked_on')->nullable();
            $table->boolean('kept')->default(false);
            $table->string('precept');
            $table->unsignedInteger('streak')->default(0);
            $table->boolean('broke')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sila_checks');
    }
};
