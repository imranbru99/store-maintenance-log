<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0036_record', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code');
            $table->string('fault_title');
            $table->date('reported_on')->nullable();
            $table->decimal('repair_cost', 12, 2)->default(0);
            $table->string('counter_name');
            $table->string('channel_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0036_record');
    }
};
