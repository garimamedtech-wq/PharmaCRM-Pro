<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clinics', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('email')->nullable()->unique();
            $table->string('phone')->unique();
            $table->foreignId('hospital_id')->constrained('hospitals')->onDelete('cascade');
            $table->enum('clinic_type', ['general', 'specialized', 'multi-specialty'])->default('general');
            $table->string('specialization');
            $table->text('address');
            $table->string('city');
            $table->string('state');
            $table->string('pincode');
            $table->time('timing_open')->nullable();
            $table->time('timing_close')->nullable();
            $table->integer('capacity')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('hospital_id');
            $table->index('city');
            $table->index('clinic_type');
            $table->index('specialization');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('clinics');
    }
};
