<?php

namespace App\Http\Controllers;

use App\Models\PriceRate;
use Illuminate\Http\Request;

class PriceRateController extends Controller
{
    public function index()
    {
        $priceRates = PriceRate::orderBy('field_type')->orderBy('day_type')->get();
        return view('price_rates.index', compact('priceRates'));
    }

    public function create()
    {
        return view('price_rates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'field_type' => 'required|in:5-a-side,7-a-side,11-a-side',
            'day_type' => 'required|in:weekday,weekend',
            'start_time' => ['required', 'regex:/^([01][0-9]|2[0-3]):(00|30)$/'],
            'end_time' => ['required', 'regex:/^([01][0-9]|2[0-3]):(00|30|59)$/', 'after:start_time'],
            'hourly_rate' => 'required|numeric|min:0',
        ]);

        PriceRate::create($validated);

        return redirect()->route('price-rates.index')->with('success', 'Đã thêm khung giá thành công.');
    }

    public function edit(PriceRate $priceRate)
    {
        return view('price_rates.edit', compact('priceRate'));
    }

    public function update(Request $request, PriceRate $priceRate)
    {
        $validated = $request->validate([
            'field_type' => 'required|in:5-a-side,7-a-side,11-a-side',
            'day_type' => 'required|in:weekday,weekend',
            'start_time' => ['required', 'regex:/^([01][0-9]|2[0-3]):(00|30)$/'],
            'end_time' => ['required', 'regex:/^([01][0-9]|2[0-3]):(00|30|59)$/', 'after:start_time'],
            'hourly_rate' => 'required|numeric|min:0',
        ]);

        $priceRate->update($validated);

        return redirect()->route('price-rates.index')->with('success', 'Đã cập nhật khung giá thành công.');
    }

    public function destroy(PriceRate $priceRate)
    {
        $priceRate->delete();
        return redirect()->route('price-rates.index')->with('success', 'Đã xóa khung giá thành công.');
    }
}
