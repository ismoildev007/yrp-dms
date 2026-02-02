<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('debt_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->decimal('previous_amount', 15, 2);
            $table->decimal('new_amount', 15, 2);
            $table->decimal('change_amount', 15, 2);
            $table->enum('action_type', ['added', 'updated', 'paid', 'set']);
            $table->text('description')->nullable();
            $table->foreignId('changed_by')->constrained('admins')->onDelete('cascade');
            $table->timestamp('created_at')->useCurrent();

            // Indexes
            $table->index('customer_id');
            $table->index('created_at');
            $table->index('changed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debt_histories');
    }
};
