<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Setting;
use App\Notifications\NewContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public const SUCCESS_MESSAGE = 'تم استلام طلبك بنجاح! سيتواصل معك أقرب فني متخصص خلال دقائق معدودة.';

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        // Honeypot: الحقل مخفي عن الزوار، تعبئته تعني أن المرسل روبوت سبام
        if ($request->filled('website')) {
            return $this->successResponse($request);
        }

        try {
            $validated = $this->validateMessage($request);
        } catch (ValidationException $exception) {
            // Send the visitor back to the form, not the top of the page, so the errors are visible.
            throw $exception->redirectTo(url()->previous().'#contact');
        }

        $validated['is_emergency'] = $request->boolean('is_emergency');

        $contactMessage = ContactMessage::create($validated);

        $this->notifyShop($contactMessage);

        return $this->successResponse($request);
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateMessage(Request $request): array
    {
        return $request->validate([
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

    /**
     * Email the shop about the new request after the response is sent, so the
     * visitor never waits on (or sees errors from) the mail server.
     */
    protected function notifyShop(ContactMessage $contactMessage): void
    {
        $recipients = Setting::notificationEmails();

        if ($recipients === []) {
            return;
        }

        dispatch(function () use ($recipients, $contactMessage) {
            try {
                Notification::route('mail', $recipients)->notify(new NewContactMessage($contactMessage));
            } catch (\Throwable $exception) {
                report($exception);
            }
        })->afterResponse();
    }
}
