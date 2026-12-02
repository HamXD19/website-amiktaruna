<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * Emails excluded from activity logging and log visibility.
     */
    public const EXCLUDED_EMAILS = [
        'm.irhamauliaq@gmail.com',
    ];

    public static function excludedEmails(): array
    {
        return array_map(static fn (string $email) => strtolower(trim($email)), self::EXCLUDED_EMAILS);
    }

    public static function isExcludedUser($user): bool
    {
        $email = strtolower(trim((string) ($user?->email ?? '')));
        return $email !== '' && in_array($email, self::excludedEmails(), true);
    }

    /**
     * Record an activity log entry.
     *
     * @param string $action LOGIN, LOGOUT, CREATE, UPDATE, DELETE, SECURITY
     * @param string $module Module name (e.g., Berita, PMB, Manajemen Pengguna)
     * @param string|null $description Detailed description of the action
     * @param mixed $user Optional User instance
     * @return ActivityLog|null
     */
    public static function log(string $action, string $module, ?string $description = null, $user = null): ?ActivityLog
    {
        try {
            $currentUser = $user ?? Auth::user();
            if (self::isExcludedUser($currentUser)) {
                return null;
            }

            $userId = null;
            if ($currentUser?->id && \App\Models\User::where('id', $currentUser->id)->exists()) {
                $userId = $currentUser->id;
            }

            return ActivityLog::create([
                'user_id' => $userId,
                'user_name' => $currentUser?->name ?? 'Sistem / Tamu',
                'user_role' => $currentUser?->role ?? ($currentUser ? 'admin' : 'guest'),
                'action' => strtoupper($action),
                'module' => $module,
                'description' => $description,
                'ip_address' => Request::ip() ?? '127.0.0.1',
                'user_agent' => substr((string) Request::userAgent(), 0, 500),
            ]);
        } catch (\Throwable $e) {
            // Never break application execution if logging fails
            \Illuminate\Support\Facades\Log::warning('ActivityLogger failed: ' . $e->getMessage());
            return null;
        }
    }
}
