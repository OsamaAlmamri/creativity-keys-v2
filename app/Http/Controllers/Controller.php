<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    /**
     * Response for an on/off toggle: JSON for the inline (fetch) toggle,
     * otherwise redirect back with a flash message (no-JS fallback).
     */
    protected function toggleResponse(bool $active, string $message): JsonResponse|RedirectResponse
    {
        if (request()->expectsJson()) {
            return response()->json(['active' => $active, 'message' => $message]);
        }

        return back()->with('success', $message);
    }
}
