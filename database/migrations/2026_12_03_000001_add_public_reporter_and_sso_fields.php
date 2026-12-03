<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('tickets', 'source')) {
                $table->string('source', 20)->default('internal')->after('type');
            }
            if (!Schema::hasColumn('tickets', 'reporter_name')) {
                $table->string('reporter_name', 120)->nullable()->after('reporter_id');
            }
            if (!Schema::hasColumn('tickets', 'reporter_department')) {
                $table->string('reporter_department', 120)->nullable()->after('reporter_name');
            }
            if (!Schema::hasColumn('tickets', 'reporter_contact')) {
                $table->string('reporter_contact', 40)->nullable()->after('reporter_department');
            }
            if (!Schema::hasColumn('tickets', 'reporter_notes')) {
                $table->text('reporter_notes')->nullable()->after('reporter_contact');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'google_id')) {
                $table->string('google_id', 191)->nullable()->unique()->after('email');
            }
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('google_id');
            }
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $cols = array_filter(
                ['source', 'reporter_name', 'reporter_department', 'reporter_contact', 'reporter_notes'],
                fn ($c) => Schema::hasColumn('tickets', $c)
            );
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'google_id')) {
                $table->dropUnique(['google_id']);
                $table->dropColumn('google_id');
            }
            if (Schema::hasColumn('users', 'avatar')) {
                $table->dropColumn('avatar');
            }
        });
    }
};
