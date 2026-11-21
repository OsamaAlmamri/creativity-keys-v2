<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $messages = $this->filteredMessages($request)
            ->paginate(15)
            ->withQueryString();

        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    /**
     * تصدير الرسائل (بنفس التصفية الحالية) كملف CSV يفتح في Excel مع دعم العربية.
     */
    public function export(Request $request): StreamedResponse
    {
        $query = $this->filteredMessages($request);
        $filename = 'messages-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Arabic correctly

            fputcsv($output, ['#', 'التاريخ', 'الاسم', 'الجوال', 'الخدمة المطلوبة', 'الحي / المنطقة', 'طوارئ', 'مقروءة', 'الرسالة', 'ملاحظات داخلية']);

            $query->chunk(500, function ($messages) use ($output) {
                foreach ($messages as $message) {
                    fputcsv($output, [
                        $message->id,
                        $message->created_at->format('Y-m-d H:i'),
                        self::csvSafe($message->name),
                        self::csvSafe($message->phone),
                        self::csvSafe($message->service_needed),
                        self::csvSafe($message->city_district),
                        $message->is_emergency ? 'نعم' : 'لا',
                        $message->is_read ? 'نعم' : 'لا',
                        self::csvSafe($message->message),
                        self::csvSafe($message->notes),
                    ]);
                }
            });

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Neutralise spreadsheet formulas in visitor-supplied text (CSV injection).
     */
    private static function csvSafe(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }

    /**
     * Messages query shared by the inbox and the CSV export.
     *
     * @return Builder<ContactMessage>
     */
    protected function filteredMessages(Request $request)
    {
        $from = $this->dateFilter($request->query('from'));
        $to = $this->dateFilter($request->query('to'));

        return ContactMessage::query()
            ->search($request->query('q'))
            ->when($request->query('filter') === 'unread', fn ($query) => $query->where('is_read', false))
            ->when($request->query('filter') === 'emergency', fn ($query) => $query->where('is_emergency', true))
            ->when($from, fn ($query) => $query->where('created_at', '>=', $from->startOfDay()))
            ->when($to, fn ($query) => $query->where('created_at', '<=', $to->endOfDay()))
            ->orderBy('created_at', 'desc');
    }

    protected function dateFilter(mixed $value): ?Carbon
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        return rescue(fn () => Carbon::createFromFormat('Y-m-d', $value), report: false);
    }

    public function show(ContactMessage $message): View
    {
        if (! $message->is_read) {
            $message->is_read = true;
            $message->save();
        }

        return view('admin.messages.show', compact('message'));
    }

    public function markAsRead(Request $request, ContactMessage $message): RedirectResponse
    {
        $message->is_read = ! $message->is_read;
        $message->save();

        // Opening a message marks it read, so going back to its page would undo "mark as unread".
        if (! $message->is_read) {
            return redirect()->route('admin.messages.index')
                ->with('success', 'تم تحديد رسالة '.$message->name.' كغير مقروءة.');
        }

        return back()->with('success', 'تم تحديد الرسالة كمقروءة.');
    }

    public function updateNotes(Request $request, ContactMessage $message): RedirectResponse
    {
        $request->validate(['notes' => 'nullable|string|max:1000']);
        $message->notes = $request->input('notes');
        $message->save();

        return back()->with('success', 'تم حفظ الملاحظات الداخلية بنجاح.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        Gate::authorize('delete', $message);

        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'تم حذف الرسالة بنجاح.');
    }
}
