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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('full_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('complaint_type')->nullable();
            $table->string('other_issue')->nullable();
            $table->date('incident_date')->nullable();
            $table->text('complaint_details')->nullable();
            $table->string('reported_before')->nullable();
            $table->string('reference_number')->nullable();
            $table->text('desired_outcome')->nullable();
            $table->string('supporting_file')->nullable();
            $table->string('supporting_image')->nullable();
            $table->boolean('consent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
