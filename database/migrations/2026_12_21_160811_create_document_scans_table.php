<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('document_scans', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->index();
            $table->string('language', 20)->default('hi'); // hi, pa, en
            $table->string('doc_type', 100)->nullable();   // Bill, Lab Report, Bank Notice, etc.
            $table->text('summary')->nullable();
            $table->string('status', 20)->default('success'); // success, failed
            $table->integer('processing_ms')->nullable();
            $table->timestamps();

            $table->index(['ip_address', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_scans');
    }
};