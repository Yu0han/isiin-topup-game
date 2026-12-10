<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('initials', 4);
            $table->string('color', 7)->default('#3A3A46');
            $table->string('item_name');
            $table->string('platform'); // mobile, pc, both
            $table->string('account_label')->default('User ID');
            $table->string('zone_label')->nullable(); // null = tidak butuh Zone ID
            $table->text('account_hint')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('sku')->unique(); // kode produk di supplier
            $table->unsignedInteger('cost_price'); // harga modal dari supplier
            $table->unsignedInteger('price'); // harga jual
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // kode channel di payment gateway
            $table->string('name');
            $table->string('group'); // qris, ewallet, va
            $table->unsignedInteger('fee_flat')->default(0);
            $table->decimal('fee_percent', 5, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice')->unique();
            $table->foreignId('game_id')->constrained();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('payment_method_id')->constrained();
            $table->string('account_id');
            $table->string('zone_id')->nullable();
            $table->string('nickname')->nullable();
            $table->string('whatsapp')->nullable();
            $table->unsignedInteger('price');
            $table->unsignedInteger('fee');
            $table->unsignedInteger('total');
            $table->string('status')->default('pending')->index();
            $table->string('payment_reference')->nullable()->index();
            $table->text('payment_payload')->nullable();
            $table->string('supplier_reference')->nullable();
            $table->string('supplier_note')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('products');
        Schema::dropIfExists('games');
    }
};
