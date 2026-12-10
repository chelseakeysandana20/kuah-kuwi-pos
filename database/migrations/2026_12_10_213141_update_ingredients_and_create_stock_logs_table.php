<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ingredients', function (Blueprint $table) {
            if (!Schema::hasColumn('ingredients', 'current_qty')) {
                $table->string('current_qty')->nullable()->after('name');
            }
            if (!Schema::hasColumn('ingredients', 'status')) {
                $table->string('status')->default('aman')->after('current_qty');
            }
            if (!Schema::hasColumn('ingredients', 'last_checked_at')) {
                $table->date('last_checked_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('ingredients', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0)->after('last_checked_at');
            }
        });

        Schema::create('ingredient_stock_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingredient_id')->constrained('ingredients')->cascadeOnDelete();
            $table->date('recorded_date');
            $table->string('qty_text');
            $table->string('status')->default('aman');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['ingredient_id', 'recorded_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredient_stock_logs');

        Schema::table('ingredients', function (Blueprint $table) {
            $table->dropColumn(['current_qty', 'last_checked_at', 'sort_order']);
        });
    }
};