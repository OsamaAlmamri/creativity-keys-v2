<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewRequest;
use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::orderBy('sort_order')->orderBy('id', 'desc')->paginate(15);

        return view('admin.reviews.index', compact('reviews'));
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

    public function toggleApproval(Review $review): RedirectResponse
    {
        $review->is_approved = ! $review->is_approved;
        $review->save();

        $status = $review->is_approved ? 'تم اعتماد التقييم وظهوره في الموقع.' : 'تم إخفاء التقييم عن الزوار.';

        return back()->with('success', $status);
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'تم حذف التقييم.');
    }
}
