<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sound_events', function (Blueprint $table) {
            $table->id();
            $table->string('subject')->default('Subject 1'); // Default value
            $table->integer('occurrence')->default(0);
            $table->timestamp('timestamp')->useCurrent()->useCurrentOnUpdate();

            // Percentage column (occurrence / 1200 * 100)
            $table->decimal('percentage', 5, 2)->storedAs('(occurrence / 1200) * 100');

            // Result column (Productive/Unproductive based on percentage)
            $table->string('result')->storedAs("
                CASE 
                    WHEN (occurrence / 1200) * 100 >= 70 THEN 'Unproductive' 
                    ELSE 'Productive' 
                END
            ");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sound_events');
    }
};

