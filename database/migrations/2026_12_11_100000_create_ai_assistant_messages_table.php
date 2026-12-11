<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Website CMS → AI assistant: the chat itself, per school and person, so it survives page
 * reloads. "Start a new chat" archives the current messages instead of deleting them.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_assistant_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('admin_id')->index();
            $table->string('role', 10); // user | assistant
            $table->text('content');
            $table->string('change_set', 36)->nullable()->index();
            $table->json('changes')->nullable();
            $table->boolean('is_error')->default(false);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            $table->index(['organization_id', 'admin_id', 'archived_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_assistant_messages');
    }
};
