<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shop_lines', fn ($t) => $t->boolean('debited')->default(false));
    }

    public function down(): void
    {
        Schema::table('shop_lines', fn ($t) => $t->dropColumn('debited'));
    }
};
