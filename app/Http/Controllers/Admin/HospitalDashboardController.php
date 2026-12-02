<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
// use App\Models\HospitalDashboardService;
use App\Services\HospitalDashboardService;
use Illuminate\Http\Request;

class HospitalDashboardController extends Controller
{
    public function index(HospitalDashboardService $service)
    {
        return view('backend.hospital-dashboard.index', [
            'hospitalData' => $service->data(),
        ]);
    }
}
