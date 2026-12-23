<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->string('location_details', 200)->nullable()->after('destination');
        });

        DB::table('packages')->where('slug', 'hornbill-festival-escape')->update([
            'location_details' => 'Kisama Heritage Village & Kohima',
        ]);
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn('location_details');
        });
    }
};
