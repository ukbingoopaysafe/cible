<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_events', function (Blueprint $table): void {
            $table->index(['department', 'created_at'], 'audit_events_dept_created_idx');
            $table->index(['department', 'event_key', 'created_at'], 'audit_events_dept_event_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('audit_events', function (Blueprint $table): void {
            $table->dropIndex('audit_events_dept_created_idx');
            $table->dropIndex('audit_events_dept_event_created_idx');
        });
    }
};
