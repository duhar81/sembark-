<?php
namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ShortUrl;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // example queries to populate UI; adjust as needed
        $generatedShortUrls = ShortUrl::where('company_id', $user->company_id)
            ->latest()->take(50)->get();

        // team members = users in same company (except SuperAdmin maybe)
        $teamMembers = User::where('company_id', $user->company_id)->get();

        // inside dashboard()
$pendingInvites = Invitation::where('company_id', $user->company_id)
    ->orderBy('created_at', 'desc')
    ->get();

return view('dashboard', [
    'user' => $user,
    'company' => $user->company,
    'shortUrls' => $generatedShortUrls,
    'teamMembers' => $teamMembers,
    'pendingInvites' => $pendingInvites,
]);
    }
}
