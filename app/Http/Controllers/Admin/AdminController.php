<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AidRecord;
use App\Models\Activity;
use App\Models\AidType;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::where('role', 'user')->get();

        $totalRequests = AidRecord::count();
        $totalAid = AidRecord::count();
        $remainingAid = 0; // no stock model available; set to 0 or compute from inventory if exists

        $recentActions = Activity::orderBy('created_at', 'desc')->limit(6)->get()->map(function ($a) {
            return [
                'title' => $a->action,
                'time' => $a->created_at->diffForHumans(),
                'status' => 'نجح',
                'status_class' => 'success',
            ];
        })->toArray();

        $newRequests = AidRecord::where('created_at', '>=', now()->subDays(7))->count();
        $activeBeneficiaries = User::where('role', 'user')->where('status', 'active')->count();

        $monetaryAid = AidRecord::whereHas('aidType', function ($q) {
            $q->where('name', 'دعم نقدي');
        })->sum('quantity');

        $inKindAid = AidRecord::whereHas('aidType', function ($q) {
            $q->where('name', '!=', 'دعم نقدي');
        })->count();

        return view('front.admin.dashboard', [
            'users' => $users,
            'totalRequests' => $totalRequests,
            'totalAid' => $totalAid,
            'remainingAid' => $remainingAid,
            'recentActions' => $recentActions,
            'newRequests' => $newRequests,
            'activeBeneficiaries' => $activeBeneficiaries,
            'monetaryAid' => $monetaryAid,
            'inKindAid' => $inKindAid,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
