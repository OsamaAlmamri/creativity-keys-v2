<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * تطبيق إجراء واحد على عدة عناصر محددة من قوائم لوحة التحكم.
 */
class BulkActionController extends Controller
{
    /**
     * Allowed resources and their actions => success message.
     *
     * @var array<string, array{model: class-string<Model>, actions: array<string, string>}>
     */
    public const RESOURCES = [
        'messages' => [
            'model' => ContactMessage::class,
            'actions' => ['mark-read' => 'تم تحديد :count رسالة كمقروءة.', 'mark-unread' => 'تم تحديد :count رسالة كغير مقروءة.', 'delete' => 'تم حذف :count رسالة.'],
        ],
        'reviews' => [
            'model' => Review::class,
            'actions' => ['approve' => 'تم اعتماد ونشر :count تقييم.', 'unapprove' => 'تم إخفاء :count تقييم.', 'delete' => 'تم حذف :count تقييم.'],
        ],
        'articles' => [
            'model' => Article::class,
            'actions' => ['publish' => 'تم نشر :count مقال.', 'unpublish' => 'تم تحويل :count مقال إلى مسودة.', 'delete' => 'تم حذف :count مقال.'],
        ],
        'gallery' => [
            'model' => GalleryItem::class,
            'actions' => ['show' => 'تم إظهار :count صورة في المعرض.', 'hide' => 'تم إخفاء :count صورة من المعرض.', 'delete' => 'تم حذف :count صورة.'],
        ],
    ];

    public function __construct(private readonly ImageUploadService $images) {}

    public function __invoke(Request $request, string $resource): RedirectResponse
    {
        abort_unless(array_key_exists($resource, self::RESOURCES), 404);

        $config = self::RESOURCES[$resource];

        $validated = $request->validate([
            'action' => ['required', Rule::in(array_keys($config['actions']))],
            'ids' => ['required', 'array', 'max:200'],
            'ids.*' => ['integer'],
        ], [
            'ids.required' => 'يرجى تحديد عنصر واحد على الأقل.',
        ]);

        if ($validated['action'] === 'delete') {
            Gate::authorize('delete-content');
        }

        /** @var Collection<int, Model> $models */
        $models = $config['model']::query()->whereKey($validated['ids'])->get();

        DB::transaction(fn () => $models->each(fn (Model $model) => $this->apply($resource, $validated['action'], $model)));

        return back()->with('success', str_replace(':count', (string) $models->count(), $config['actions'][$validated['action']]));
    }

    /**
     * Apply one action to one model. Goes through the model (not a mass
     * query) so model events and file cleanup still run.
     */
    private function apply(string $resource, string $action, Model $model): void
    {
        if ($action === 'delete') {
            $model->delete();

            if ($model instanceof Article || $model instanceof GalleryItem) {
                $this->images->delete($model->image_url);
            }

            return;
        }

        match ("{$resource}.{$action}") {
            'messages.mark-read' => $model->forceFill(['is_read' => true])->save(),
            'messages.mark-unread' => $model->forceFill(['is_read' => false])->save(),
            'reviews.approve' => $model->forceFill(['is_approved' => true])->save(),
            'reviews.unapprove' => $model->forceFill(['is_approved' => false])->save(),
            'articles.publish' => $model->forceFill(['is_published' => true, 'published_at' => $model->published_at ?? now()])->save(),
            'articles.unpublish' => $model->forceFill(['is_published' => false])->save(),
            'gallery.show' => $model->forceFill(['is_active' => true])->save(),
            'gallery.hide' => $model->forceFill(['is_active' => false])->save(),
        };
    }
}
