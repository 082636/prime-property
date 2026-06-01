<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $query = Property::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_property', 'like', "%{$search}%")
                    ->orWhere('group', 'like', "%{$search}%")
                    ->orWhere('kawasan', 'like', "%{$search}%");
            });
        }

        if ($kawasan = $request->get('kawasan')) {
            $query->where('kawasan', 'like', "%{$kawasan}%");
        }

        if ($lebar_min = $request->get('lebar_min')) {
            $query->where('lebar', '>=', $lebar_min);
        }

        if ($harga_max = $request->get('harga_max')) {
            $query->where('price', '<=', $harga_max);
        }

        if ($hadap = $request->get('hadap')) {
            $query->where('hadap', 'like', "%{$hadap}%");
        }

        if ($tipe = $request->get('tipe')) {
            $query->where('tipe', $tipe);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($siap = $request->get('siap')) {
            $query->where('siap', $siap);
        }

        if ($carport = $request->get('carport')) {
            $query->where('carport', true);
        }

        $perPage = (int) $request->get('per_page', 50);
        $perPage = in_array($perPage, [25, 50, 100]) ? $perPage : 50;

        $properties = $query->with('primaryImage')->latest()->paginate($perPage)->withQueryString();

        $activeFilters = collect($request->only([
            'search', 'kawasan', 'lebar_min', 'harga_max', 'hadap', 'tipe', 'status', 'siap', 'carport',
        ]))->filter()->keys();

        $isOverview = $request->route()->named('agent.dashboard');

        $totalValue = Property::sum('price');
        $activeListings = Property::where('status', 'In Stock')->count();
        $inStockCount = Property::where('status', 'In Stock')->count();
        $soldOutCount = Property::where('status', 'Sold Out')->count();
        $recentProperties = Property::with('primaryImage')->latest()->take(3)->get();
        $featuredProperty = Property::with('primaryImage')->where('featured', true)->inRandomOrder()->first();

        return view('agent.dashboard', compact(
            'properties', 'activeFilters', 'isOverview', 'totalValue', 'activeListings',
            'inStockCount', 'soldOutCount', 'recentProperties', 'featuredProperty'
        ));
    }
}
