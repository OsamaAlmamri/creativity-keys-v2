<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Audit trail of who changed what in the admin panel.
 */
class ActivityLog extends Model
{
    use Prunable;

    public const UPDATED_AT = null;

    public const RETENTION_DAYS = 180;

    /** Display names for subject types. */
    public const SUBJECT_LABELS = [
        'service' => 'خدمة',
        'service_category' => 'صنف خدمات',
        'article' => 'مقال',
        'gallery_item' => 'صورة معرض',
        'review' => 'تقييم',
        'contact_message' => 'رسالة عميل',
        'user' => 'مستخدم',
        'setting' => 'إعداد',
    ];

    /** Display names for actions. */
    public const ACTION_LABELS = [
        'created' => 'إضافة',
        'updated' => 'تعديل',
        'deleted' => 'حذف',
        'settings.updated' => 'تعديل إعداد',
        'auth.login' => 'تسجيل دخول',
        'auth.logout' => 'تسجيل خروج',
        'auth.failed' => 'محاولة دخول فاشلة',
        'auth.password_reset' => 'استعادة كلمة المرور',
    ];

    /** Attributes never stored in the change diff. */
    private const HIDDEN_ATTRIBUTES = ['password', 'remember_token', 'created_at', 'updated_at', 'views_count'];

    /** When false (e.g. while seeding), nothing is recorded. */
    public static bool $enabled = true;

    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'subject_label', 'changes', 'ip_address'];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param  array<string, array{old: mixed, new: mixed}>|null  $changes
     */
    public static function record(string $action, ?Model $subject = null, ?string $label = null, ?array $changes = null, ?int $userId = null): ?self
    {
        if (! static::$enabled) {
            return null;
        }

        return static::create([
            'user_id' => $userId ?? Auth::id(),
            'action' => $action,
            'subject_type' => $subject ? static::subjectType($subject) : ($action === 'settings.updated' ? 'setting' : null),
            'subject_id' => $subject?->getKey(),
            'subject_label' => $label !== null ? Str::limit($label, 250) : null,
            'changes' => $changes ?: null,
            'ip_address' => app()->runningInConsole() ? null : request()->ip(),
        ]);
    }

    /**
     * Old/new pairs for the attributes that changed in the last save.
     *
     * @return array<string, array{old: mixed, new: mixed}>
     */
    public static function diff(Model $model): array
    {
        $changes = [];

        foreach (array_keys($model->getChanges()) as $attribute) {
            if ($attribute === 'password') {
                $changes['password'] = ['old' => null, 'new' => 'تم تغيير كلمة المرور'];

                continue;
            }

            if (in_array($attribute, self::HIDDEN_ATTRIBUTES, true)) {
                continue;
            }

            $changes[$attribute] = [
                'old' => static::summarise($model->getOriginal($attribute)),
                'new' => static::summarise($model->getAttribute($attribute)),
            ];
        }

        return $changes;
    }

    public static function subjectType(Model $model): string
    {
        return Str::snake(class_basename($model));
    }

    public function actionLabel(): string
    {
        return self::ACTION_LABELS[$this->action] ?? $this->action;
    }

    public function subjectTypeLabel(): ?string
    {
        return $this->subject_type ? (self::SUBJECT_LABELS[$this->subject_type] ?? $this->subject_type) : null;
    }

    /**
     * Entries older than the retention period are removed by `model:prune`.
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        return static::where('created_at', '<', now()->subDays(self::RETENTION_DAYS));
    }

    private static function summarise(mixed $value): mixed
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i');
        }

        if (is_array($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return is_string($value) ? Str::limit(strip_tags($value), 300) : $value;
    }
}
