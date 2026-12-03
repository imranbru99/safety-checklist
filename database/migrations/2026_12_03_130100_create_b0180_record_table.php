<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0180_record', function (Blueprint $table) {
            $table->id();
            $table->string('checklist_name');
            $table->string('site_name');
            $table->dateTime('checked_at')->nullable();
            $table->string('machine_code');
            $table->string('priority_band');
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0180_record');
    }
};
