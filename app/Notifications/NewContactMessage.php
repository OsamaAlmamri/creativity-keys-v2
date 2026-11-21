<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

/**
 * Email to the shop when a visitor submits the contact form.
 */
class NewContactMessage extends Notification
{
    use Queueable;

    public function __construct(public readonly ContactMessage $contactMessage) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = $this->contactMessage;
        $siteName = Setting::get('site_name', 'مفتاح الإبداع');

        $subject = $message->is_emergency
            ? "🚨 طلب طوارئ عاجل من {$message->name} - {$siteName}"
            : "طلب جديد من {$message->name} - {$siteName}";

        $mail = (new MailMessage)
            ->subject($subject)
            ->greeting($message->is_emergency ? 'طلب طوارئ عاجل!' : 'وصل طلب جديد من الموقع')
            ->line("**العميل:** {$message->name}")
            ->line("**الجوال:** {$message->phone}")
            ->line('**الخدمة المطلوبة:** '.($message->service_needed ?: 'طلب عام'))
            ->line('**الحي / المنطقة:** '.($message->city_district ?: 'غير محدد'))
            ->line('**الرسالة:** '.Str::limit($message->message, 500))
            ->action('عرض الطلب في لوحة التحكم', route('admin.messages.show', $message))
            ->line('للتواصل السريع عبر واتساب: '.$message->whatsappUrl());

        if ($message->is_emergency) {
            $mail->error();
        }

        return $mail;
    }
}
