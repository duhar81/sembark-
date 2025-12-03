<?php
namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class InvitationController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'email' => ['required','email'],
            'role' => ['required','string', Rule::in(['Member','Sales','Manager','Admin'])],
            'company_id' => ['required','exists:companies,id']
        ]);

        $sender = Auth::user();

        // Invitation rules
        if ($sender->isSuperAdmin() && strtolower($request->role) === 'admin') {
            return $this->respondForbidden($request, 'SuperAdmin cannot invite Admin role.');
        }

        if (strtolower($sender->role->name ?? '') === 'admin' && in_array(strtolower($request->role), ['admin','member'])) {
            return $this->respondForbidden($request, 'Admin cannot invite Admin or Member in their company.');
        }

        // avoid duplicate invites for same email and company
        $existing = Invitation::where('email', $request->email)
            ->where('company_id', $request->company_id)
            ->whereNull('accepted_at') // optional if you track acceptance
            ->first();

        if ($existing) {
            // respond gracefully
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['message' => 'An invitation already exists for this email and company.'], 200);
            }
            return redirect()->back()->with('invite_error', 'An invitation already exists for this email and company.');
        }

        $token = Str::random(40);
        $inv = Invitation::create([
            'email' => $request->email,
            'company_id' => $request->company_id,
            'invited_by' => $sender->id,
            'token' => $token,
            'role' => $request->role,
            'expires_at' => now()->addDays(7)
        ]);

        // (Optional) send invitation email here - omitted for brevity
        // Mail::to($inv->email)->send(new InvitationMail($inv));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($inv, 201);
        }

        // For non-AJAX browser requests, redirect back with success flash
        return redirect()
            ->back()
            ->with('invite_success', 'Invitation sent to '.$inv->email);
    }

    // small helper to unify forbidden response for both json and browser
    protected function respondForbidden(Request $request, string $message)
    {
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['error' => $message], 403);
        }
        return redirect()->back()->with('invite_error', $message);
    }
}
