<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('booking_status_histories', function(Blueprint $table) {
        $table->id(); $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
        $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
        $table->string('from_status',30)->nullable(); $table->string('to_status',30);
        $table->text('reason')->nullable(); $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('booking_status_histories'); }
};