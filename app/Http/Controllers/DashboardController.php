<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request as a single action.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function __invoke(Request $request): RedirectResponse
    {
        return $this->index($request);
    }

    /**
     * Redirects the user to their role-specific dashboard.
     *
     * This method leverages the `getDashboardRoute()` function from the User model
     * to get the correct URL path, which effectively prevents redirect loops
     * that can occur when using named routes in this context.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function index(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        // Menggunakan fungsi getDashboardRoute() yang sudah ada di model User.
        // Ini adalah praktik yang lebih baik karena logikanya terpusat
        // dan mengembalikan path URL absolut, yang memutus redirect loop.
        $redirectPath = $user->getDashboardRoute();

        return redirect($redirectPath);
    }
}
