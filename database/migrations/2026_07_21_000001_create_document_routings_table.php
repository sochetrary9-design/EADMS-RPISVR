<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table: document_routings
     * Tracks every forward/route action between users and departments.
     * Complements document_status_history (which tracks status changes)
     * by recording who sent the document to whom, and why.
     */
    public function up(): void
    {
        Schema::create('document_routings', function (Blueprint $table) {
            $table->id('routing_id');

            $table->unsignedBigInteger('document_id');
            $table->unsignedBigInteger('sender_id')->comment('User who forwarded/routed the document');
            $table->unsignedBigInteger('receiver_user_id')->nullable()->comment('Target user, if routed to a specific person');
            $table->unsignedBigInteger('receiver_dept_id')->nullable()->comment('Target department, if routed to a unit');

            $table->enum('action', [
                'created',
                'forwarded',
                'approved',
                'rejected',
                'commented',
                'returned',
                'archived',
            ])->default('forwarded')->comment('The workflow action performed');

            $table->text('remarks')->nullable()->comment('Official annotation or minute accompanying this action');
            $table->boolean('is_read')->default(false)->comment('Whether the receiver has acknowledged/read this routing');

            $table->timestamp('created_at')->useCurrent();

            // Foreign keys
            $table->foreign('document_id')
                  ->references('document_id')
                  ->on('documents')
                  ->onDelete('cascade');

            $table->foreign('sender_id')
                  ->references('user_id')
                  ->on('users')
                  ->onDelete('restrict');

            $table->foreign('receiver_user_id')
                  ->references('user_id')
                  ->on('users')
                  ->onDelete('set null');

            $table->foreign('receiver_dept_id')
                  ->references('department_id')
                  ->on('departments')
                  ->onDelete('set null');

            // Indexes
            $table->index(['document_id', 'created_at'], 'idx_routing_timeline');
            $table->index('sender_id');
            $table->index('receiver_user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_routings');
    }
};
