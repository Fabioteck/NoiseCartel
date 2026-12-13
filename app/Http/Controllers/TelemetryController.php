<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visit;

class TelemetryController extends Controller
{
    public function ping(Request $request)
    {
        $visitId = $request->session()->get('active_visit_id');

        if ($visitId) {
            Visit::where('id', $visitId)->increment('seconds_spent', 10);
        }

        return response()->noContent();
    }
}
