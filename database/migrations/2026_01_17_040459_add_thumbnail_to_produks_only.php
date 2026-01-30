<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // 1. Cek apakah kolom thumbnail sudah ada
        if (!Schema::hasColumn('produks', 'thumbnail')) {
            Schema::table('produks', function (Blueprint $table) {
                $table->string('thumbnail')->nullable()->after('gambar');
            });
            
            // 2. Update thumbnail dari gambar yang sudah ada
            DB::statement("
                UPDATE produks 
                SET thumbnail = 
                    CASE 
                        WHEN gambar LIKE '[%' THEN 
                            JSON_UNQUOTE(JSON_EXTRACT(gambar, '$[0]'))
                        ELSE gambar
                    END
                WHERE thumbnail IS NULL AND gambar IS NOT NULL
            ");
        }
    }

    public function down()
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn('thumbnail');
        });
    }
};