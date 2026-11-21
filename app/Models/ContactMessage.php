<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Models\Concerns\Searchable;
use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ContactMessage extends Model
{
    use LogsActivity;

    /** Only deletions are worth auditing; read/unread toggles would be noise. */
    protected array $loggedEvents = ['deleted'];

    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    use Searchable;

    /** @var list<string> */
    protected array $searchable = ['name', 'phone', 'message', 'service_needed', 'city_district'];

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

    /**
     * رابط محادثة واتساب مع العميل برسالة افتتاحية جاهزة.
     * يحوّل الأرقام السعودية المحلية (05xxxxxxxx أو 5xxxxxxxx) إلى الصيغة الدولية 9665xxxxxxxx.
     */
    public function whatsappUrl(?string $greeting = null): string
    {
        $digits = preg_replace('/\D/', '', (string) $this->phone);
        $digits = preg_replace('/^00/', '', $digits);

        if (str_starts_with($digits, '0')) {
            $digits = '966'.substr($digits, 1);
        } elseif (strlen($digits) === 9 && str_starts_with($digits, '5')) {
            $digits = '966'.$digits;
        }

        $greeting ??= 'السلام عليكم '.$this->name.'، بخصوص طلبك من '.Setting::get('site_name', 'مفتاح الإبداع');

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($greeting);
    }

    protected function casts(): array
    {
        return [
            'is_emergency' => 'boolean',
            'is_read' => 'boolean',
        ];
    }
}
