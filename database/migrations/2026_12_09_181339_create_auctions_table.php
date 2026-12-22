
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auctions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('car_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->decimal('starting_price', 12, 2);
            $table->decimal('current_price', 12, 2);

            $table->dateTime('starts_at');
            $table->dateTime('ends_at');

            $table->string('status')->default('upcoming');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
};
