<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    private const CHART_DAYS = 30;

    public function index(): View
    {
        // One aggregate query per table instead of one query per number.
        $messages = ContactMessage::toBase()->selectRaw(
            'count(*) as total,
             sum(case when is_read = 0 then 1 else 0 end) as unread,
             sum(case when is_read = 0 and is_emergency = 1 then 1 else 0 end) as emergency_unread'
        )->first();

        $reviews = Review::toBase()->selectRaw(
            'count(*) as total,
             sum(case when is_approved = 0 then 1 else 0 end) as pending,
             avg(case when is_approved = 1 then rating end) as average_rating'
        )->first();

        $articles = Article::toBase()->selectRaw(
            'sum(case when is_published = 1 and (published_at is null or published_at <= ?) then 1 else 0 end) as live,
             sum(case when is_published = 1 and published_at > ? then 1 else 0 end) as scheduled,
             sum(case when is_published = 0 then 1 else 0 end) as drafts',
            [now(), now()]
        )->first();

        $stats = [
            'services_count' => Service::where('is_active', true)->count(),
            'gallery_count' => GalleryItem::count(),
            'reviews_count' => (int) $reviews->total,
            'pending_reviews' => (int) $reviews->pending,
            'average_rating' => $reviews->average_rating !== null ? round((float) $reviews->average_rating, 1) : null,
            'messages_count' => (int) $messages->total,
            'unread_messages' => (int) $messages->unread,
            'emergency_messages' => (int) $messages->emergency_unread,
            'articles_live' => (int) $articles->live,
            'articles_scheduled' => (int) $articles->scheduled,
            'articles_drafts' => (int) $articles->drafts,
            'users_count' => User::count(),
        ];

        $latestMessages = ContactMessage::latest()->take(6)->get();
        $topArticles = Article::published()->orderByDesc('views_count')->take(5)->get(['id', 'title', 'slug', 'views_count']);
        $messagesPerDay = $this->messagesPerDay();
        $recentActivity = auth()->user()->isAdmin()
            ? ActivityLog::with('user:id,name')->latest('id')->take(8)->get()
            : collect();

        return view('admin.dashboard', compact('stats', 'latestMessages', 'topArticles', 'messagesPerDay', 'recentActivity'));
    }

    /**
     * Messages received per day over the last 30 days (days in the admins' timezone).
     *
     * @return Collection<int, array{date: string, label: string, count: int}>
     */
    private function messagesPerDay(): Collection
    {
        $timezone = config('app.display_timezone');
        $start = now($timezone)->startOfDay()->subDays(self::CHART_DAYS - 1);

        $counts = ContactMessage::where('created_at', '>=', $start->copy()->setTimezone(config('app.timezone')))
            ->pluck('created_at')
            ->countBy(fn (Carbon $createdAt) => $createdAt->copy()->setTimezone($timezone)->toDateString());

        return collect(range(0, self::CHART_DAYS - 1))->map(function (int $offset) use ($start, $counts) {
            $day = $start->copy()->addDays($offset);

            return [
                'date' => $day->toDateString(),
                'label' => $day->translatedFormat('j F'),
                'count' => (int) ($counts[$day->toDateString()] ?? 0),
            ];
        });
    }
}
