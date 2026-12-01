<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('office_settings', function (Blueprint $table) {
            $table->id();
            $table->time('work_start')->default('07:30:00');
            $table->time('late_limit')->default('08:00:00');
            $table->time('work_end')->default('16:00:00');
            $table->json('working_days')->nullable();
            $table->decimal('office_lat', 10, 7)->default(0.7892750);
            $table->decimal('office_lng', 10, 7)->default(127.3765500);
            $table->integer('radius_meter')->default(100);
            $table->boolean('require_location')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('office_settings');
    }
};
