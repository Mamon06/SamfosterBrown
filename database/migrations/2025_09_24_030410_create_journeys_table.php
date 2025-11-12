<?php

use App\Models\User;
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
        Schema::create('journeys', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained();
            $table->string('name_of_trip');
            $table->json('country_name')->nullable();
            $table->json('city_name')->nullable();
            $table->date('pick_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('who_coming_journey')->nullable();
            $table->string('why_where')->nullable();
            $table->string('trip_about')->nullable();
            $table->string('where_most_excited')->nullable();
            $table->string('description_manual')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journeys');
    }
};
