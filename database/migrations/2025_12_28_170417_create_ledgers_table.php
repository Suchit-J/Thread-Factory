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
        Schema::create('ledgers', function (Blueprint $table) {
            $table->id();
            $table->date('entry_date');
            $table->time('entry_time')->nullable();

            // Department identifies where the record belongs (e.g., 'dyeing', 'winding')
            $table->string('department');

            // Description details
            $table->string('thread_type'); // e.g., 2/60
            $table->string('shade_code'); // e.g., 1029
            $table->string('additional_info')->nullable(); // e.g., "from Dyeing"

            // Quantities
            $table->decimal('qty_in', 10, 2)->default(0);
            $table->decimal('qty_out', 10, 2)->default(0);

            // Status for tracking (e.g., 'pending', 'completed', 'damaged')
            $table->string('status')->default('completed');

            // This allows us to link an 'Outward' from Dyeing to an 'Inward' in Wet Dyed
            $table->unsignedBigInteger('parent_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ledgers');
    }
};
