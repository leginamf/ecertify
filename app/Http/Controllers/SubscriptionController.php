<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public const PRICE_PER_CERTIFICATE = 2000;
    public const FREE_QUOTA_LIMIT = 5;

    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $freeLimit = (int) ($user->free_quota_limit ?? self::FREE_QUOTA_LIMIT);
        $freeUsed = min((int) ($user->free_certificates_used ?? 0), $freeLimit);
        $freeRemaining = max(0, $freeLimit - $freeUsed);
        $paidRemaining = (int) ($user->paid_quota ?? 0);

        return view('admin.users.subscriptions', [
            'user' => $user,
            'pricePerCertificate' => self::PRICE_PER_CERTIFICATE,
            'freeLimit' => $freeLimit,
            'freeUsed' => $freeUsed,
            'freeRemaining' => $freeRemaining,
            'paidRemaining' => $paidRemaining,
            'totalAvailableQuota' => $freeRemaining + $paidRemaining,
        ]);
    }

    public function buyQuota(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        /** @var User $user */
        $user = Auth::user();

        $quantity = (int) $validated['quantity'];
        $totalPrice = $quantity * self::PRICE_PER_CERTIFICATE;

        $user->increment('paid_quota', $quantity);

        return redirect()
            ->route('user.subscription.index')
            ->with(
                'status',
                "Berhasil membeli {$quantity} kuota sertifikat tambahan (Total: Rp" . number_format($totalPrice, 0, ',', '.') . ")."
            );
    }
}