<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('alert_settings', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->unsignedBigInteger('favorite_id');
            $table->foreign('favorite_id')->references('id')->on('favorites')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->string('wind_direction')->nullable();
            $table->integer('wind_speed_min')->nullable();
            $table->integer('wind_speed_max')->nullable();
            $table->boolean('planning_ahead')->default(false);
            $table->date('specific_day')->nullable();
            $table->string('hours_of_day')->nullable();

            $table->boolean('is_active')->default(true);

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('alert_settings');
    }
};
