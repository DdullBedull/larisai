<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('pemilik')->after('password');
            $table->unsignedBigInteger('shop_id')->nullable()->after('role');
            $table->index('shop_id');
        });

        // akun yang sudah ada = pemilik kedainya sendiri
        DB::table('users')->update(['shop_id' => DB::raw('id')]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['shop_id']);
            $table->dropColumn(['role', 'shop_id']);
        });
    }
};
