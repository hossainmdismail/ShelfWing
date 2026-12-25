<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBuyerApplicationRequest;
use App\Models\Buyer\Lead;
use App\Models\GlobalSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BuyerApplicationController extends Controller
{
    public function create(): View
    {
        return view('buyer.apply', ['settings' => GlobalSetting::current()]);
    }

    public function store(StoreBuyerApplicationRequest $request): RedirectResponse
    {
        DB::transaction(fn () => Lead::create([
            ...$request->safe()->except('consent'),
            'source' => 'Website', 'status' => 'New', 'applied_at' => now(),
        ]));

        return to_route('buyer.apply')->with('applied', true);
    }
}
