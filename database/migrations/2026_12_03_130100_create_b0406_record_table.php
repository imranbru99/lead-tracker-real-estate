<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0406_record', function (Blueprint $table) {
            $table->id();
            $table->string('property_code');
            $table->string('address_line');
            $table->string('agent_name');
            $table->date('opened_on')->nullable();
            $table->unsignedInteger('quantity_count')->default(0);
            $table->text('condition_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0406_record');
    }
};
