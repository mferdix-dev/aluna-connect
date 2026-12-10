<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rename the legacy demo username without touching unrelated accounts.
     */
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        $targetExists = DB::table('users')->where('username', 'akuncobadisini')->exists();
        if (! $targetExists) {
            DB::table('users')
                ->where('username', 'ferdiadit12')
                ->update(['username' => 'akuncobadisini']);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        $legacyExists = DB::table('users')->where('username', 'ferdiadit12')->exists();
        if (! $legacyExists) {
            DB::table('users')
                ->where('username', 'akuncobadisini')
                ->where('email', 'ferdi@example.com')
                ->update(['username' => 'ferdiadit12']);
        }
    }
};
