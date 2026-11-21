<?php

namespace App\Models;

use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'service_needed',
        'city_district',
        'is_emergency',
        'message',
        'is_read',
        'notes',
    ];

    public const UNREAD_COUNT_CACHE_KEY = 'admin:unread_messages_count';

    protected static function booted(): void
    {
        $forgetUnreadCount = fn () => Cache::forget(self::UNREAD_COUNT_CACHE_KEY);

        static::saved($forgetUnreadCount);
        static::deleted($forgetUnreadCount);
    }

    /**
     * عدد الرسائل غير المقروءة (مخزن مؤقتاً لدقيقة، ويُحدَّث فور أي تغيير على الرسائل).
     */
    public static function unreadCount(): int
    {
        return Cache::remember(self::UNREAD_COUNT_CACHE_KEY, 60, fn () => static::where('is_read', false)->count());
    }

    protected function casts(): array
    {
        return [
            'is_emergency' => 'boolean',
            'is_read' => 'boolean',
        ];
    }
}
