<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('activity_logs') || !Schema::hasTable('users')) {
            return;
        }

        $excludedEmails = \App\Services\ActivityLogger::excludedEmails();
        if (empty($excludedEmails)) {
            return;
        }

        $placeholders = implode(',', array_fill(0, count($excludedEmails), '?'));
        $excludedUserIds = DB::table('users')
            ->whereRaw("LOWER(email) IN ({$placeholders})", $excludedEmails)
            ->pluck('id')
            ->all();

        DB::table('activity_logs')
            ->where(function ($q) use ($excludedUserIds, $excludedEmails) {
                if (!empty($excludedUserIds)) {
                    $q->whereIn('user_id', $excludedUserIds);
                    foreach ($excludedEmails as $email) {
                        $q->orWhere('description', 'like', "%{$email}%");
                    }
                } else {
                    foreach ($excludedEmails as $idx => $email) {
                        if ($idx === 0) {
                            $q->where('description', 'like', "%{$email}%");
                        } else {
                            $q->orWhere('description', 'like', "%{$email}%");
                        }
                    }
                }
            })
            ->delete();
    }

    public function down(): void
    {
        // Data cleanup migration; cannot restore deleted historical log rows.
    }
};
