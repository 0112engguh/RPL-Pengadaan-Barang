<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Recorder
{
    public static function number(string $settingKey, string $defaultPrefix, string $modelClass, string $column): string
    {
        $prefix = Setting::get($settingKey, $defaultPrefix);
        $date = now()->format('Ymd');

        do {
            $number = $prefix.'-'.$date.'-'.Str::upper(Str::random(4));
        } while ($modelClass::where($column, $number)->exists());

        return $number;
    }

    public static function log(string $action, string $description, ?Model $subject = null, ?User $user = null): void
    {
        ActivityLog::create([
            'user_id' => $user?->id ?? auth()->id(),
            'action' => $action,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'description' => $description,
        ]);
    }

    public static function notify(User $user, string $title, string $message, ?string $url = null): void
    {
        $user->notify(new \App\Notifications\SystemNotification($title, $message, $url));
    }
}
