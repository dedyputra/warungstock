<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $warung = $request->user()->warung;

        return view('pages.dashboard', [
            'warung' => $warung,
            'totalPengguna' => $warung?->users()->count() ?? 0,
        ]);
    }
}
