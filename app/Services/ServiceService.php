<?php

namespace App\Services;

use App\Http\Controllers\Api\HrController;
use App\Http\Controllers\Api\PaidServiceController;
use App\Http\Controllers\Api\SubscriptionServiceController;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use App\Models\PaidService;
use App\Models\SubscriptionService;
use Illuminate\Http\Request;

class ServiceService
{
    /**
    * Handle services index by key. Keeps the exact same responses as before.
    */
    public function handleIndex(Request $request)
    {
        $key = $request->get('key');

        if (!$key) {
            return api_error('Package key is required');
        }

        $paidServices = [
            'accounting_software',
            'projects_sales',
            'contracts_audit',
        ];

        $subscriptionServices = [
            'accounting_services',
            'smart',
            'start',
            'audited_balances',
            'projects_study',
        ];

        $otherServices = [
            'human_resources'
        ];

        if (in_array($key, $paidServices)) {
            return (new PaidServiceController())->index($request);
        } elseif (in_array($key, $subscriptionServices)) {
            return (new SubscriptionServiceController())->index($request);
        } elseif (in_array($key, $otherServices)) {
            return (new HrController())->index($request);
        }

        return api_error('Invalid service key');
    }

    /**
    * Search packages and related services by a query string.
    * Returns an array with 'ok' flag and either 'message' or 'packages' collection.
    * The controller will handle transforming to PackageResource and api_success.
    */
    public function search(?string $query): array
    {
        $query = trim((string) $query);
        if (!$query) {
            return ['ok' => false, 'message' => __('messages.search_query_required')];
        }

        $likeTerm = '%' . $query . '%';
        
        $applySearch = function ($builder) use ($likeTerm) {
            return $builder->where(function ($q) use ($likeTerm) {
                $q->where('name->ar', 'like', $likeTerm)
                  ->orWhere('name->en', 'like', $likeTerm)
                  ->orWhere('description->ar', 'like', $likeTerm)
                  ->orWhere('description->en', 'like', $likeTerm);
            });
        };

        $packageIds = $applySearch(Package::query())
            ->pluck('id')
            ->toArray();

        $paidServicePackageIds = $applySearch(PaidService::query())
            ->whereNotNull('package_id')
            ->pluck('package_id')
            ->toArray();

        $subscriptionServicePackageIds = $applySearch(SubscriptionService::query())
            ->whereNotNull('package_id')
            ->pluck('package_id')
            ->toArray();

        $allPackageIds = array_unique(array_merge(
            $packageIds,
            $paidServicePackageIds,
            $subscriptionServicePackageIds
        ));

        if (empty($allPackageIds)) {
            return ['ok' => false, 'message' => __('messages.no_results_found')];
        }

        $packages = Package::with([
            'paidServices',
            'subscriptionServices',
        ])
            ->whereIn('id', $allPackageIds)
            ->active()
            ->get();

        if ($packages->isEmpty()) {
            return ['ok' => false, 'message' => __('messages.no_results_found')];
        }

        return ['ok' => true, 'packages' => $packages];
    }
}
