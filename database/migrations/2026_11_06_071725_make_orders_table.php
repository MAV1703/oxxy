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
        Schema::create('orders', function(Blueprint $table)
		{
			$table->id();
			$table->timestamps(); 
			$table->foreignId('user_id')->constrained()->onDelete('cascade');
			$table->string('user_name');
			$table->string('user_phone');
			$table->string('size')->nullable();
			$table->date('date');
			$table->boolean('is_urgently')->default(0);
			$table->text('description')->nullable();
			$table->json('files')->nullable();
			$table->integer('price')->nullable();
			$table->integer('status_id')->default(1);
		}
		);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
