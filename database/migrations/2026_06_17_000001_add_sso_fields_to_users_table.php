<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('account_type', 20)->after('password');
            $table->string('identifier', 64)->after('account_type');
            $table->string('source_system', 20)->after('identifier');
            $table->unsignedBigInteger('source_user_id')->nullable()->after('source_system');
            $table->unsignedBigInteger('source_person_id')->nullable()->after('source_user_id');
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
            $table->unique(['account_type', 'identifier']);
            $table->index(['email', 'source_system']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['account_type', 'identifier']);
            $table->dropIndex(['email', 'source_system']);
            $table->dropColumn([
                'account_type',
                'identifier',
                'source_system',
                'source_user_id',
                'source_person_id',
                'last_login_at',
            ]);
        });
    }
};
