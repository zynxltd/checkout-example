<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_staff', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('password');
            $t->string('role');
            $t->boolean('enabled')->default(true);
        });
        Schema::create('shop_orders', function (Blueprint $t) {
            $t->id();
            $t->boolean('sample')->default(false);
            $t->string('number')->index();
            $t->string('receipt')->unique();
            $t->timestamp('placed_at')->index();
            $t->string('name');
            $t->string('email')->index();
            $t->text('address');
            $t->boolean('club');
            $t->string('channel');
            $t->string('status')->default('Unfulfilled');
            $t->string('tracking')->nullable();
            $t->string('carrier')->nullable();
            $t->integer('subtotal');
            $t->integer('discount');
            $t->integer('delivery');
            $t->integer('total');
            $t->integer('credited')->default(0);
            $t->string('code')->nullable();
        });
        Schema::create('shop_lines', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained('shop_orders');
            $t->string('sku')->index();
            $t->string('name');
            $t->integer('qty');
            $t->integer('amount');
        });
        Schema::create('shop_stock', function (Blueprint $t) {
            $t->id();
            $t->boolean('sample');
            $t->string('sku');
            $t->integer('quantity');
            $t->integer('threshold')->default(5);
            $t->unique(['sample', 'sku']);
        });
        Schema::create('shop_offers', function (Blueprint $t) {
            $t->id();
            $t->boolean('sample');
            $t->string('code');
            $t->string('kind');
            $t->integer('amount');
            $t->date('starts');
            $t->date('ends');
            $t->boolean('enabled')->default(true);
            $t->unique(['sample', 'code']);
        });
        Schema::create('shop_events', function (Blueprint $t) {
            $t->id();
            $t->boolean('sample');
            $t->string('actor');
            $t->string('subject')->index();
            $t->text('description');
            $t->timestamp('created_at');
        });
    }

    public function down(): void
    {
        foreach (['events', 'offers', 'stock', 'lines', 'orders', 'staff'] as $table) {
            Schema::dropIfExists('shop_'.$table);
        }
    }
};
