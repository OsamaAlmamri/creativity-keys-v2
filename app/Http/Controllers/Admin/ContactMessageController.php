<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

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
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'تم حذف الرسالة بنجاح.');
    }
}
