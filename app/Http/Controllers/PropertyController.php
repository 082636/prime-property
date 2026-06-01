<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function show(Property $property): View
    {
        $property->load('images');

        return view('agent.property-detail', compact('property'));
    }

    public function create(): View
    {
        return view('agent.property-form', ['property' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $data['hadap'] = $request->has('hadap') ? (array) $request->input('hadap') : [];
        $data['kawasan'] = $request->filled('kawasan')
            ? array_map('trim', explode(',', $request->input('kawasan')))
            : [];
        $data['carport'] = $request->boolean('carport');
        $data['featured'] = $request->boolean('featured');

        $property = Property::create($data);

        $this->handleImageUploads($request, $property);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'create',
            'model_type' => Property::class,
            'model_id' => $property->id,
            'new_values' => $property->toArray(),
        ]);

        return redirect('/agent/dashboard')
            ->with('success', 'Properti berhasil ditambahkan.');
    }

    public function edit(Property $property): View
    {
        $property->load('images');

        return view('agent.property-form', compact('property'));
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $data['hadap'] = $request->has('hadap') ? (array) $request->input('hadap') : [];
        $data['kawasan'] = $request->filled('kawasan')
            ? array_map('trim', explode(',', $request->input('kawasan')))
            : [];
        $data['carport'] = $request->boolean('carport');
        $data['featured'] = $request->boolean('featured');

        $oldValues = $property->toArray();

        $property->update($data);

        $this->handleImageUploads($request, $property);

        if ($request->has('delete_images')) {
            $images = PropertyImage::whereIn('id', (array) $request->input('delete_images'))->get();

            foreach ($images as $image) {
                if (! str_starts_with($image->path, 'http')) {
                    Storage::disk('public')->delete($image->path);
                }
                $image->delete();
            }
        }

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'update',
            'model_type' => Property::class,
            'model_id' => $property->id,
            'old_values' => $oldValues,
            'new_values' => $property->fresh()->toArray(),
        ]);

        return redirect('/agent/dashboard')
            ->with('success', 'Properti berhasil diperbarui.');
    }

    public function destroy(Request $request, Property $property): RedirectResponse
    {
        foreach ($property->images as $image) {
            if (! str_starts_with($image->path, 'http')) {
                Storage::disk('public')->delete($image->path);
            }
        }

        $property->delete();

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'delete',
            'model_type' => Property::class,
            'model_id' => $property->id,
        ]);

        return redirect('/agent/dashboard')
            ->with('success', 'Properti berhasil dihapus.');
    }

    public function setPrimaryImage(Request $request, Property $property, PropertyImage $image): RedirectResponse
    {
        $property->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('success', 'Foto utama berhasil diubah.');
    }

    protected function handleImageUploads(Request $request, Property $property): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $hasExisting = $property->images()->exists();

        foreach ($request->file('images') as $file) {
            $path = $file->store('properties', 'public');

            PropertyImage::create([
                'property_id' => $property->id,
                'path' => $path,
                'is_primary' => ! $hasExisting && $property->images()->count() === 0,
            ]);
        }
    }

    protected function rules(): array
    {
        return [
            'nama_property' => ['required', 'string', 'max:255'],
            'group' => ['nullable', 'string', 'max:255'],
            'lebar' => ['required', 'numeric', 'min:0'],
            'panjang' => ['required', 'numeric', 'min:0'],
            'hadap' => ['nullable', 'array'],
            'hadap.*' => ['string'],
            'tipe' => ['required', 'in:Ruko,Villa'],
            'tingkat' => ['required', 'numeric', 'min:0'],
            'price' => ['required', 'integer', 'min:0'],
            'carport' => ['nullable'],
            'status' => ['required', 'in:In Stock,Sold Out'],
            'siap' => ['required', 'in:Siap Huni,Siap Kosong,Siap Huni Renovasi'],
            'maps_link' => ['nullable', 'url', 'max:2048'],
            'kawasan' => ['nullable', 'string', 'max:1000'],
            'unit' => ['nullable', 'string', 'max:255'],
            'featured' => ['nullable'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer', 'exists:property_images,id'],
        ];
    }
}
