<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Throwable;

/**
 * صيانة النظام: تنفيذ أوامر Artisan المسموح بها فقط من داخل لوحة التحكم
 * (بديل للاستضافة المشتركة عند تعذر الوصول إلى سطر الأوامر).
 */
class SystemController extends Controller
{
    /**
     * قائمة الأوامر المسموح بها حصراً. لا يمكن تنفيذ أي أمر خارج هذه القائمة.
     *
     * @var array<string, array{command: string, parameters: array<string, mixed>, label: string, description: string}>
     */
    public const COMMANDS = [
        'migrate' => [
            'command' => 'migrate',
            'parameters' => ['--force' => true],
            'label' => 'تحديث قاعدة البيانات',
            'description' => 'تنفيذ ملفات الترحيل (Migrations) الجديدة دون حذف أي بيانات.',
        ],
        'optimize-clear' => [
            'command' => 'optimize:clear',
            'parameters' => [],
            'label' => 'مسح الذاكرة المؤقتة',
            'description' => 'مسح ذاكرة الإعدادات والمسارات والواجهات والكاش بالكامل.',
        ],
        'config-cache' => [
            'command' => 'config:cache',
            'parameters' => [],
            'label' => 'تخزين الإعدادات مؤقتاً',
            'description' => 'تسريع تحميل ملفات الإعدادات في بيئة الإنتاج.',
        ],
        'route-cache' => [
            'command' => 'route:cache',
            'parameters' => [],
            'label' => 'تخزين المسارات مؤقتاً',
            'description' => 'تسريع تحميل مسارات الموقع في بيئة الإنتاج.',
        ],
        'view-cache' => [
            'command' => 'view:cache',
            'parameters' => [],
            'label' => 'تجهيز الواجهات مسبقاً',
            'description' => 'ترجمة جميع قوالب Blade مسبقاً لتسريع عرض الصفحات.',
        ],
        'prune-activity' => [
            'command' => 'model:prune',
            'parameters' => ['--model' => [ActivityLog::class]],
            'label' => 'تنظيف سجل النشاطات القديم',
            'description' => 'حذف سجلات النشاطات الأقدم من 180 يوماً (يعمل تلقائياً يومياً إذا كان الـ Cron مفعلاً).',
        ],
        'storage-link' => [
            'command' => 'storage:link',
            'parameters' => [],
            'label' => 'ربط مجلد التخزين',
            'description' => 'إنشاء الرابط الرمزي لعرض الصور المرفوعة على الموقع.',
        ],
    ];

    public function index(): View
    {
        return view('admin.system.index', [
            'commands' => self::COMMANDS,
        ]);
    }

    public function run(string $command): RedirectResponse
    {
        abort_unless(array_key_exists($command, self::COMMANDS), 404);

        $definition = self::COMMANDS[$command];

        try {
            Artisan::call($definition['command'], $definition['parameters']);
            $output = trim(Artisan::output());

            return redirect()->route('admin.system.index')
                ->with('success', 'تم تنفيذ أمر "'.$definition['label'].'" بنجاح.')
                ->with('command_output', $output !== '' ? $output : 'تم التنفيذ دون مخرجات.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('admin.system.index')
                ->with('error', 'تعذر تنفيذ أمر "'.$definition['label'].'". راجع سجل الأخطاء للتفاصيل.');
        }
    }
}
