<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\DemoRequest;
use App\Models\Organization;
use App\Models\PlatformActivityLog;
use App\Models\SaasSubscription;
use App\Models\TrialSignupRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSchools = Organization::count();
        $activeSchools = Organization::whereIn('status', ['active', 'trial'])->count();
        $trialSchools = Organization::where('status', 'trial')->count();
        $suspendedSchools = Organization::whereIn('status', ['suspended', 'past_due', 'inactive', 'cancelled'])->count();

        $currentSubscriptions = SaasSubscription::current()->with('plan')->get();

        // Only subscriptions that are billed count as revenue: a free trial or a complimentary plan
        // pays nothing, even when its plan has a price.
        $billed = $currentSubscriptions->filter(fn ($sub) => in_array($sub->status->value, ['active', 'past_due'], true));

        $mrr = $billed
            ->filter(fn ($sub) => $sub->plan)
            ->sum(function ($sub) {
                $price = (float) $sub->plan->price;

                return $sub->plan->billing_interval === 'year' ? $price / 12 : $price;
            });

        $openDemoRequests = DemoRequest::whereIn('status', ['new', 'contacted', 'demo_scheduled'])->count();
        $pendingTrialRequests = TrialSignupRequest::where('status', 'pending')->count();

        return view('platform.dashboard', [
            'totalSchools' => $totalSchools,
            'activeSchools' => $activeSchools,
            'trialSchools' => $trialSchools,
            'suspendedSchools' => $suspendedSchools,
            'mrr' => $mrr,
            'paidSubscriptions' => $billed->count(),
            'openDemoRequests' => $openDemoRequests,
            'pendingTrialRequests' => $pendingTrialRequests,
            'recentSchools' => Organization::with('currentSubscription.plan')->latest()->take(6)->get(),
            'recentDemoRequests' => DemoRequest::latest()->take(6)->get(),
            'recentTrialRequests' => TrialSignupRequest::with('plan')->latest()->take(6)->get(),
            'recentActivity' => PlatformActivityLog::with(['admin', 'organization'])->latest('created_at')->take(10)->get(),
        ]);
    }
}
