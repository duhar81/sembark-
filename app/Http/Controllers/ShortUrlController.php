<?php
// app/Http/Controllers/ShortUrlController.php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ShortUrlController extends Controller
{
    use AuthorizesRequests; // ensure controller can call $this->authorize()

    public function store(Request $request)
    {
        // authorize via policy (ensure policy registered in AuthServiceProvider)
        $this->authorize('create', ShortUrl::class);

        $request->validate([
            'original_url' => 'required|url|max:2000',
        ]);

        $user = Auth::user();

        // create unique 6-char code
        $code = Str::random(6);
        while (ShortUrl::where('code', $code)->exists()) {
            $code = Str::random(6);
        }

        $short = ShortUrl::create([
            'code' => $code,
            'original_url' => $request->input('original_url'),
            'user_id' => $user->id,
            'company_id' => $user->company_id,
            'publicly_resolvable' => false,
            'clicks' => 0,
        ]);

        // If AJAX / API request => return JSON
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($short, 201);
        }

        // For normal browser requests: redirect back to dashboard and show the created short URL
        // we store the full short link in the session for flash display
        $fullShort = url('/s/' . $short->code);

        return redirect()
            ->route('dashboard')
            ->with('short_created', [
                'code' => $short->code,
                'url'  => $fullShort,
                'original' => $short->original_url,
            ]);
    }

    public function resolve(string $code)
    {
        // find or fail
        $short = ShortUrl::where('code', $code)->firstOrFail();

        // not publicly resolvable
        if (!$short->publicly_resolvable && ! Auth::check()) {
            abort(403, 'This short URL is not publicly resolvable.');
        }

        // Increment clicks (atomic)
        $short->increment('clicks');

        // redirect to original url (external)
        return redirect()->away($short->original_url);
    }
}
