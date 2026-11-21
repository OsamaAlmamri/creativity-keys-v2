<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewRequest;
use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $reviews = Review::query()
            ->search($request->query('q'))
            ->when($request->query('status') === 'approved', fn ($query) => $query->where('is_approved', true))
            ->when($request->query('status') === 'pending', fn ($query) => $query->where('is_approved', false))
            ->when($request->filled('rating'), fn ($query) => $query->where('rating', $request->integer('rating')))
            ->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        $pendingCount = Review::where('is_approved', false)->count();

        return view('admin.reviews.index', compact('reviews', 'pendingCount'));
    }

    public function store(ReviewRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $validated['is_approved'] = $request->boolean('is_approved');

        Review::create($validated);

        return redirect()->route('admin.reviews.index')->with('success', 'تمت إضافة التقييم بنجاح.');
    }

    public function update(ReviewRequest $request, Review $review): RedirectResponse
    {
        $validated = $request->validated();

        $validated['is_approved'] = $request->boolean('is_approved');

        $review->update($validated);

        return redirect()->route('admin.reviews.index')->with('success', 'تم تعديل بيانات التقييم بنجاح.');
    }

    public function toggleApproval(Review $review): JsonResponse|RedirectResponse
    {
        $review->is_approved = ! $review->is_approved;
        $review->save();

        $status = $review->is_approved ? 'تم اعتماد التقييم وظهوره في الموقع.' : 'تم إخفاء التقييم عن الزوار.';

        return $this->toggleResponse($review->is_approved, $status);
    }

    public function destroy(Review $review): RedirectResponse
    {
        Gate::authorize('delete', $review);

        $review->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'تم حذف التقييم.');
    }
}
