<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->string('division')->nullable()->after('fonction');
            $table->string('bureau')->nullable()->after('division');
            $table->string('cabinet')->nullable()->after('bureau');
        });
    }

    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->dropColumn(['division', 'bureau', 'cabinet']);
        });
    }
};
