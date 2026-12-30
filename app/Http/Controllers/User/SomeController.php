<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SomeController extends Controller
{
    /**
     * Persist a user's preferred dashboard theme.
     *
     * The front-end theme toggle works client-side (localStorage), this
     * endpoint is kept for backwards compatibility with older forms/AJAX
     * requests that post to the changetheme route.
     */
    public function changetheme(Request $request)
    {
        $theme = $request->input('theme', $request->input('dashboard_style', $request->input('style')));

        if (!in_array($theme, ['light', 'dark'], true)) {
            $theme = $request->session()->get('site-theme', 'light');
            if (!in_array($theme, ['light', 'dark'], true)) {
                $theme = 'light';
            }
        }

        $request->session()->put('site-theme', $theme);

        $user = Auth::user();
        if ($user) {
            // Update the legacy dashboard_style column if it is available.
            try {
                User::where('id', $user->id)->update(['dashboard_style' => $theme]);
            } catch (\Throwable $e) {
                // Ignore databases where the column is not present.
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 200,
                'theme' => $theme,
                'success' => 'Theme updated successfully.',
            ]);
        }

        return redirect()->back();
    }
}
