<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('live_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('current_question_id')->nullable()->constrained('questions');
            $table->boolean('is_accepting_answers')->default(false);
            $table->boolean('show_results')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('live_statuses');
    }
};