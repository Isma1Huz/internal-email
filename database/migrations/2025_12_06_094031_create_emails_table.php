<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('message_id')->index();
            $table->string('from')->nullable();
            $table->text('to')->nullable();
            $table->string('subject')->nullable();
            $table->longText('body_html')->nullable();
            $table->longText('body_text')->nullable();
            $table->string('folder')->default('INBOX');
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->unique(['user_id','message_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('emails');
    }
};
