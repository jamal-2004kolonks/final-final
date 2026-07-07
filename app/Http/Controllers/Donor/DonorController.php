<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class DonorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $totalDonationsCount = Donation::where('user_id', $user->id)->count();
        
        $donationValuesByCurrency = Donation::where('user_id', $user->id)
            ->selectRaw('currency, sum(amount) as total')
            ->groupBy('currency')
            ->pluck('total', 'currency');
        
        $lastDonation = Donation::where('user_id', $user->id)->latest('donated_at')->first();
        
        $query = Donation::where('user_id', $user->id);

        if ($request->filled('date_from')) {
            $query->whereDate('donated_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('donated_at', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $donations = $query->latest('donated_at')->paginate(10)->withQueryString();

        return view('front.donor.dashboard', [
            'totalDonations' => $totalDonationsCount,
            'donationValuesByCurrency' => $donationValuesByCurrency,
            'lastDonationDate' => $lastDonation ? \Carbon\Carbon::parse($lastDonation->donated_at)->format('Y-m-d') : 'لم يحدث بعد',
            'donations' => $donations,
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('front.donor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'currency' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        $user = Auth::user();

        Donation::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'currency' => $request->currency,
            'payment_method' => $request->payment_method,
            'status' => 'completed',
            'donated_at' => now(),
        ]);

        Activity::create([
            'user_id' => $user->id,
            'action' => 'إضافة تبرع',
            'details' => 'تم التبرع بمبلغ ' . $request->amount . ' ' . $request->currency,
        ]);

        return redirect()->route('donor.dashboard')->with('success', 'تم تسجيل التبرع بنجاح.');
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
