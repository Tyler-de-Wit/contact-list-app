<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Message;
use App\Models\Topic;
use App\Models\User;
use Illuminate\View\View;

final class AdminController extends Controller
{
    /**
     * Administration Dashboard Controller
     *
     * @return View
     */
    public function dashboard()
    {
        // Abort unless the user has the admin role so clients can't access the dashboard
        abort_unless(auth()->user()?->is_admin, 403);

        // Resource statistics totals
        $contactsCount = Contact::where('archived', '!=', true)->count();
        $companiesCount = Company::count();
        $topicsCount = Topic::count();
        $messagesCount = Message::count();

        $resourceStatisticsLabels = [
            'contacts',
            'companies',
            'topics',
            'messages',
        ];
        $resourceStatisticsValues = [
            $contactsCount,
            $companiesCount,
            $topicsCount,
            $messagesCount,
        ];

        // User statistics totals
        $usersCount = User::count();
        $usersVerifiedCount = User::whereNotNull('email_verified_at')->count();
        $usersUnverifiedCount = User::whereNull('email_verified_at')->count();
        $usersSuspendedCount = User::whereNotNull('suspended_at')->count();
        $usersBannedCount = User::whereNotNull('banned_at')->count();
        $usersSignedInCount = 1;

        return view('admin.dashboard')
            ->with('resourceStatisticsLabels', $resourceStatisticsLabels)
            ->with('resourceStatisticsValues', $resourceStatisticsValues)
            ->with('usersCount', $usersCount)
            ->with('usersVerifiedCount', $usersVerifiedCount)
            ->with('usersUnverifiedCount', $usersUnverifiedCount)
            ->with('usersSuspendedCount', $usersSuspendedCount)
            ->with('usersBannedCount', $usersBannedCount)
            ->with('usersSignedInCount', $usersSignedInCount);
    }

    /**
     * List all the users.
     */
    public function index()
    {
        $users = User::orderBy('name')->paginate(10);

        return view('admin.users.index')->with('users', $users);
    }
}
