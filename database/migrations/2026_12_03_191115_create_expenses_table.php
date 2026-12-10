
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('description');

            $table->enum('category', [
                'rent',
                'water',
                'electricity',
                'internet',
                'supplies',
                'maintenance',
                'salaries',
                'taxes',
                'other'
            ]);

            $table->decimal('amount', 10, 2);

            $table->date('expense_date');

            $table->enum('payment_method', [
                'pix',
                'cash',
                'credit_card',
                'debit_card',
                'other'
            ]);

            $table->enum('status', [
                'pending',
                'paid'
            ])->default('pending');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};