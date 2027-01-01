<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PracticeDashboardController extends Controller
{
    public function logout(Request $request): RedirectResponse
    {
        DB::connection('supabase_progress')->table('activity_logs')->insert([
            'admin_id' => $request->attributes->get('practice_admin')->id,
            'action' => 'sign_out',
        ]);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->away('https://'.config('practice.admin_host').'/cdn-cgi/access/logout');
    }
}
