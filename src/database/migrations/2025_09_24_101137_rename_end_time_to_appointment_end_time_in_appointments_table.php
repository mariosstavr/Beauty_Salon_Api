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
    public function up(): void
{
    Schema::table('appointments', function (Blueprint $table) {
        $table->renameColumn('end_time', 'appointment_end_time');
    });
}

public function down(): void
{
    Schema::table('appointments', function (Blueprint $table) {
        $table->renameColumn('appointment_end_time', 'end_time');
    });
}

};
