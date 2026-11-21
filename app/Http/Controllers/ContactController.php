<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public const SUCCESS_MESSAGE = 'تم استلام طلبك بنجاح! سيتواصل معك أقرب فني متخصص خلال دقائق معدودة.';

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        // Honeypot: الحقل مخفي عن الزوار، تعبئته تعني أن المرسل روبوت سبام
        if ($request->filled('website')) {
            return $this->successResponse($request);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'service_needed' => 'nullable|string|max:150',
            'city_district' => 'nullable|string|max:100',
            'is_emergency' => 'nullable|boolean',
            'message' => 'required|string|max:2000',
        ], [
            'name.required' => 'يرجى إدخال الاسم الكريم',
            'phone.required' => 'يرجى إدخال رقم الجوال للتواصل السريع',
            'message.required' => 'يرجى كتابة تفاصيل طلبك أو مشكلتك',
        ]);

        $validated['is_emergency'] = $request->boolean('is_emergency');

        ContactMessage::create($validated);

        return $this->successResponse($request);
    }

    protected function successResponse(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => self::SUCCESS_MESSAGE,
            ]);
        }

        return redirect()->to(url()->previous().'#contact')
            ->with('success', self::SUCCESS_MESSAGE);
    }
}
