<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0583_record', function (Blueprint $table) {
            $table->id();
            $table->string('folio_no');
            $table->string('room_code');
            $table->date('arrive_on')->nullable();
            $table->date('follow_up_on')->nullable();
            $table->text('condition_note')->nullable();
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0583_record');
    }
};
