<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * سجل النشاطات: من غيّر ماذا ومتى (لمدير النظام فقط).
 */
class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $from = $this->date($request->query('from'));
        $to = $this->date($request->query('to'));

        $logs = ActivityLog::with('user:id,name')
            ->when($request->filled('user'), fn ($query) => $query->where('user_id', $request->integer('user')))
            ->when($request->filled('type'), fn ($query) => $query->where('subject_type', $request->query('type')))
            ->when($request->query('action') === 'auth', fn ($query) => $query->where('action', 'like', 'auth.%'))
            ->when(in_array($request->query('action'), ['created', 'updated', 'deleted', 'settings.updated'], true),
                fn ($query) => $query->where('action', $request->query('action')))
            ->when($request->filled('q'), fn ($query) => $query->where('subject_label', 'like', '%'.$request->query('q').'%'))
            ->when($from, fn ($query) => $query->where('created_at', '>=', $from))
            ->when($to, fn ($query) => $query->where('created_at', '<=', $to->endOfDay()))
            ->latest('id')
            ->paginate(30)
            ->withQueryString();

        $users = User::orderBy('name')->pluck('name', 'id');

        return view('admin.activity.index', compact('logs', 'users'));
    }

    private function date(mixed $value): ?Carbon
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        return rescue(
            fn () => Carbon::createFromFormat('Y-m-d', $value, config('app.display_timezone'))->startOfDay()->setTimezone(config('app.timezone')),
            report: false
        );
    }
}
