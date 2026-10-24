<?php

namespace App\Http\Controllers;

use App\Services\PlanCollectionService;


class SSLController extends Controller
{
    public function ssl(PlanCollectionService $plans)
    {
        $data = $plans->legacyPlans('ssl', session('currency'));
        return view('user.ssl', compact('data'));
    }
}
