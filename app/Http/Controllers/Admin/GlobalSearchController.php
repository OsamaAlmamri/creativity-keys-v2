<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Search behind the Ctrl+K command palette: a few matches per content type.
 */
class GlobalSearchController extends Controller
{
    private const LIMIT = 5;

    public function __invoke(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q'));

        if (mb_strlen($term) < 2) {
            return response()->json(['groups' => []]);
        }

        $groups = [
            [
                'label' => 'الخدمات',
                'items' => Service::search($term)->take(self::LIMIT)->get()->map(fn (Service $service) => [
                    'title' => $service->title,
                    'subtitle' => $service->is_active ? 'خدمة نشطة' : 'خدمة معطلة',
                    'url' => route('admin.services.edit', $service),
                ]),
            ],
            [
                'label' => 'المقالات',
                'items' => Article::search($term)->take(self::LIMIT)->get()->map(fn (Article $article) => [
                    'title' => $article->title,
                    'subtitle' => $article->is_published ? 'منشور' : 'مسودة',
                    'url' => route('admin.articles.edit', $article),
                ]),
            ],
            [
                'label' => 'الطلبات والرسائل',
                'items' => ContactMessage::search($term)->latest()->take(self::LIMIT)->get()->map(fn (ContactMessage $message) => [
                    'title' => $message->name.' — '.$message->phone,
                    'subtitle' => Str::limit($message->service_needed ?: $message->message, 60),
                    'url' => route('admin.messages.show', $message),
                ]),
            ],
            [
                'label' => 'التقييمات',
                'items' => Review::search($term)->take(self::LIMIT)->get()->map(fn (Review $review) => [
                    'title' => $review->client_name,
                    'subtitle' => Str::limit($review->comment, 60),
                    'url' => route('admin.reviews.index', ['q' => $review->client_name]),
                ]),
            ],
            [
                'label' => 'معرض الأعمال',
                'items' => GalleryItem::search($term)->take(self::LIMIT)->get()->map(fn (GalleryItem $item) => [
                    'title' => $item->title,
                    'subtitle' => $item->category,
                    'url' => route('admin.gallery.index', ['q' => $item->title]),
                ]),
            ],
        ];

        if ($request->user()->isAdmin()) {
            $groups[] = [
                'label' => 'المستخدمون',
                'items' => User::search($term)->take(self::LIMIT)->get()->map(fn (User $user) => [
                    'title' => $user->name,
                    'subtitle' => $user->email,
                    'url' => route('admin.users.index', ['q' => $user->email]),
                ]),
            ];
        }

        return response()->json([
            'groups' => collect($groups)->filter(fn (array $group) => $group['items']->isNotEmpty())->values(),
        ]);
    }
}
