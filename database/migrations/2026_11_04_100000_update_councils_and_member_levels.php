<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `councils` MODIFY `name_ar` VARCHAR(255) NULL');
        DB::statement('ALTER TABLE `councils` MODIFY `name_en` VARCHAR(255) NULL');
        DB::statement('ALTER TABLE `councils` MODIFY `name_tr` VARCHAR(255) NULL');

        Schema::table('members', function (Blueprint $table) {
            if (! Schema::hasColumn('members', 'level_ar')) {
                $table->string('level_ar')->nullable()->after('name_tr');
            }
            if (! Schema::hasColumn('members', 'level_en')) {
                $table->string('level_en')->nullable()->after('level_ar');
            }
            if (! Schema::hasColumn('members', 'level_tr')) {
                $table->string('level_tr')->nullable()->after('level_en');
            }
        });

        if (Schema::hasColumn('members', 'level')) {
            DB::table('members')->orderBy('id')->chunkById(100, function ($rows) {
                foreach ($rows as $row) {
                    DB::table('members')->where('id', $row->id)->update([
                        'level_ar' => $row->level_ar ?: $row->level,
                        'level_en' => $row->level_en ?: $row->level,
                        'level_tr' => $row->level_tr ?: $row->level,
                    ]);
                }
            });

            Schema::table('members', function (Blueprint $table) {
                $table->dropColumn('level');
            });
        }

        DB::statement('ALTER TABLE `members` MODIFY `level_ar` VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE `members` MODIFY `level_en` VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE `members` MODIFY `level_tr` VARCHAR(255) NOT NULL');
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            if (! Schema::hasColumn('members', 'level')) {
                $table->string('level')->nullable()->after('name_tr');
            }
        });

        DB::table('members')->orderBy('id')->chunkById(100, function ($rows) {
            foreach ($rows as $row) {
                DB::table('members')->where('id', $row->id)->update([
                    'level' => $row->level_en ?? $row->level_ar ?? $row->level_tr,
                ]);
            }
        });

        Schema::table('members', function (Blueprint $table) {
            if (Schema::hasColumn('members', 'level_ar')) {
                $table->dropColumn(['level_ar', 'level_en', 'level_tr']);
            }
        });

        DB::statement('ALTER TABLE `councils` MODIFY `name_ar` VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE `councils` MODIFY `name_en` VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE `councils` MODIFY `name_tr` VARCHAR(255) NOT NULL');
    }
};
