<?php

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
        Schema::table('members', function (Blueprint $table) {
            $table->string('type')->default('member')->after('position_id');
            $table->unsignedBigInteger('council_id')->nullable()->after('type');
            $table->foreign('council_id')->references('id')->on('councils')->nullOnDelete();
            $table->string('status')->nullable()->after('council_id');
            $table->index(['type', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropForeign(['council_id']);
            $table->dropIndex(['type', 'status']);
            $table->dropColumn(['type', 'council_id', 'status']);
        });
    }
};
