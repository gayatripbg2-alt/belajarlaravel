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
        Schema::table('suppliers', function (Blueprint $table) {
             if (!Schema::hasColumn('suppliers', 'name')) {
                $table->string('name', 100)->after('id');
            }
            if (!Schema::hasColumn('suppliers', 'address')) {
                $table->text('address')->nullable()->after('name');
            }
            if (!Schema::hasColumn('suppliers', 'province')) {
                $table->string('province', 100)->nullable()->after('address');
            }
            if (!Schema::hasColumn('suppliers', 'city')) {
                $table->string('city', 100)->nullable()->after('province');
            }
            if (!Schema::hasColumn('suppliers', 'postcode')) {
                $table->string('postcode', 20)->nullable()->after('city');
            }
            if (!Schema::hasColumn('suppliers', 'phone')) {
                $table->string('phone', 20)->nullable()->after('postcode');
            }
            if (!Schema::hasColumn('suppliers', 'fax')) {
                $table->string('fax', 20)->nullable()->after('phone');
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'addres',
                'province',
                'city',
                'postcode',
                'phone',
                'fax'
            ]);

        });
    }
};
