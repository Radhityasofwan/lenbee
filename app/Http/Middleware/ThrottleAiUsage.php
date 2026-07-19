<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Batasi penggunaan AI per user per hari + rate limit per menit.
 *
 * Limit:
 * - Teacher: 50 request/hari, max 10/menit
 * - Student: 30 request/hari, max 5/menit
 */
class ThrottleAiUsage
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if (!$user) return $next($request);

        $isTeacher = method_exists($user, 'isTeacher') ? $user->isTeacher()
            : (strtolower($user->role?->value ?? $user->role ?? '') === 'teacher');
        $isStudent = method_exists($user, 'isStudent') ? $user->isStudent()
            : (strtolower($user->role?->value ?? $user->role ?? '') === 'student');

        // Read limits from tenant settings (admin-configurable), with defaults
        $tenant     = $user->tenant;
        $limits     = $tenant?->settings['ai_feature_limits'] ?? [];
        // Try to match a specific feature limit, or use global defaults
        $featureKey = $this->detectFeature($request);
        $featureCfg = $featureKey ? ($limits[$featureKey] ?? []) : [];
        $defaultTeacher = 50; $defaultStudent = 30; $defaultPerMin = 10;

        $maxPerDay  = $isStudent
            ? (int)($featureCfg['student_daily'] ?? $defaultStudent)
            : (int)($featureCfg['teacher_daily'] ?? $defaultTeacher);
        $maxPerMin  = (int)($featureCfg['per_minute'] ?? $defaultPerMin);
        $userId     = $user->id;
        $todayKey   = 'ai_usage:' . date('Y-m-d') . ':user:' . $userId;
        $minuteKey  = 'ai_rate:' . date('Y-m-d-H-i') . ':user:' . $userId;

        // Per-minute rate limit
        $minuteCount = Cache::get($minuteKey, 0);
        if ($minuteCount >= $maxPerMin) {
            return response()->json([
                'error'   => 'Rate limit tercapai',
                'message' => "Maksimal {$maxPerMin} request per menit. Coba lagi nanti.",
            ], 429);
        }

        // Daily quota
        $todayCount = Cache::get($todayKey, 0);
        if ($todayCount >= $maxPerDay) {
            return response()->json([
                'error'   => 'Kuota harian habis',
                'message' => "Kuota AI harian ({$maxPerDay} request) sudah habis. Reset besok.",
            ], 429);
        }

        // Increment counters
        Cache::increment($minuteKey, 1, 60);
        Cache::increment($todayKey, 1, 86400);

        // Track per-model usage for admin dashboard (map route → config key)
        $useCase = $this->detectFeature($request) ?? ($request->route()->getName() ?? 'unknown');
        \App\Services\GeminiService::trackUsage($useCase);

        $response = $next($request);

        // Attach usage headers
        if (method_exists($response, 'header')) {
            $remaining = $maxPerDay - $todayCount - 1;
            $response->header('X-AI-Remaining', max(0, $remaining));
            $response->header('X-AI-Limit', $maxPerDay);
        }

        return $response;
    }

    /** Detect which AI feature is being used from the route name. */
    private function detectFeature(Request $request): ?string
    {
        $name = $request->route()?->getName() ?? '';
        return match(true) {
            str_contains($name, 'grade')           => 'essay_grading',
            str_contains($name, 'generate-questions') || str_contains($name, 'materials.questions') => 'question_gen',
            str_contains($name, 'chat') && str_contains($name, 'teacher') => 'teaching_assist',
            str_contains($name, 'chat') && str_contains($name, 'student') => 'tutor_chat',
            str_contains($name, 'feedback-mass')   => 'feedback_mass',
            str_contains($name, 'lesson')           => 'lesson_plan',
            default                                 => null,
        };
    }
}
