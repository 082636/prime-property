<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function landing(): View
    {
        $featuredProperties = Property::with('primaryImage')->available()->latest()->take(12)->get();

        return view('public.landing', compact('featuredProperties'));
    }

    public function listings(Request $request): View
    {
        $query = Property::with('primaryImage');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_property', 'like', "%{$search}%")
                    ->orWhere('group', 'like', "%{$search}%");
            });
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

        if ($hargaMax = $request->get('harga_max')) {
            $query->where('price', '<=', (int) $hargaMax);
        }

        $properties = $query->latest()->paginate(12)->withQueryString();

        return view('public.listings', compact('properties'));
    }

    public function propertyDetail(Property $property): View
    {
        $property->load('images');

        return view('public.property-detail', compact('property'));
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function contactStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'no_hp' => ['required', 'string', 'min:10', 'max:20'],
            'pesan' => ['required', 'string', 'max:5000'],
        ]);

        Contact::create($validated);

        return back()->with('success', 'Pesan Anda telah terkirim. Kami akan menghubungi Anda segera.');
    }
}
