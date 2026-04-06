<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_notices', function (Blueprint $table) {
            $table->id();
            $table->string('publisher_name');
            $table->string('street_address');
            $table->string('postal_code', 32);
            $table->string('city');
            $table->string('email');
            $table->string('phone', 100)->nullable();
            $table->text('supplementary_text')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_notices');
    }
};
