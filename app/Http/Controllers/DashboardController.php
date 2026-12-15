<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Mechanic;
use App\Models\Service;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalCustomers' => Customer::count(),
            'totalVehicles' => Vehicle::count(),
            'totalMechanics' => Mechanic::count(),
            'totalServices' => Service::count(),
            'totalTransactions' => Transaction::count(),
        ]);
    }
}
