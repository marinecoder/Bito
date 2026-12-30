<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->paginate(20);
        $unreadCount = Auth::user()->unreadNotifications()->count();

        return view('user.notification')->with([
            'title' => 'Notifications',
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();
        }

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        Auth::user()->notifications()->where('id', $id)->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Fix legacy or broken action URLs for notifications.
     */
    public static function fixActionUrl(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        if (str_contains($url, '/dashboard/mplans')) {
            return url('dashboard/buy-plan');
        }
        if (str_contains($url, '/dashboard/verification')) {
            return url('dashboard/verify-account');
        }
        if (str_contains($url, '/dashboard/signals')) {
            return url('dashboard/trade-signals');
        }
        if (str_contains($url, '/dashboard/nfts')) {
            return url('dashboard/nft-gallery');
        }
        if (str_ends_with(rtrim($url, '/'), '/dashboard/loans')) {
            return url('dashboard/my-loans');
        }

        return $url;
    }

    /**
     * Return unread notifications for the bell dropdown (AJAX).
     */
    public function unread()
    {
        $notifications = Auth::user()->unreadNotifications()->latest()->take(5)->get();
        $count = Auth::user()->unreadNotifications()->count();

        return response()->json([
            'count' => $count,
            'notifications' => $notifications->map(function ($n) {
                $url = self::fixActionUrl($n->data['action_url'] ?? null);
                return [
                    'id'         => $n->id,
                    'title'      => $n->data['title'] ?? '',
                    'message'    => $n->data['message'] ?? '',
                    'icon'       => $n->data['icon'] ?? 'bell',
                    'action_url' => (($n->data['type'] ?? null) === 'kyc') ? null : $url,
                    'time'       => $n->created_at->diffForHumans(),
                ];
            }),
        ]);
    }
}
