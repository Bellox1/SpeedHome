<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\ContactRequest;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Admin Dashboard Overview.
     */
    public function index()
    {
        $pendingCount = Property::where('status', 'pending')->count();
        $publishedCount = Property::where('status', 'published')->count();
        $recentContacts = ContactRequest::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('pendingCount', 'publishedCount', 'recentContacts'));
    }

    /**
     * List properties pending validation.
     */
    public function pending()
    {
        $properties = Property::where('status', 'pending')->with('owner')->latest()->get();
        return view('admin.properties.pending', compact('properties'));
    }

    /**
     * List all published properties.
     */
    public function published()
    {
        $properties = Property::where('status', 'published')->with('owner')->latest()->get();
        return view('admin.properties.published', compact('properties'));
    }

    /**
     * List all owners registered on the platform.
     */
    public function owners()
    {
        $owners = \App\Models\User::where('role', 'owner')->withCount('properties')->get();
        return view('admin.owners.index', compact('owners'));
    }

    /**
     * Show details of a specific owner.
     */
    public function showOwner(\App\Models\User $owner)
    {
        if ($owner->role !== 'owner') {
            abort(404);
        }
        $owner->load('properties');
        return view('admin.owners.show', compact('owner'));
    }

    /**
     * Show form to create a property as admin.
     */
    public function createProperty()
    {
        return view('admin.properties.create');
    }

    /**
     * Store property created by admin.
     */
    public function storeProperty(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'neighborhood' => 'required|string|max:255',
            'type' => 'required|in:chambre,studio,appartement',
            'bathroom_type' => 'required|in:privée,partagée',
            'monthly_rent' => 'required|numeric|min:0',
            'public_price' => 'required|numeric|min:0',
            'months_advance' => 'required|integer|min:1',
            'photos.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $property = Property::create(array_merge($request->except('photos'), [
            'user_id' => auth()->id(),
            'status' => 'published',
            'has_garage' => $request->has('has_garage'),
            'is_furnished' => $request->has('is_furnished'),
            'deposit_amount' => $request->deposit_amount ?? 0,
            'rooms' => $request->rooms ?? 1,
        ]));

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('properties', 'public');
                \App\Models\PropertyPhoto::create([
                    'property_id' => $property->id,
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('admin.properties.published')->with('success', 'Le logement a été créé et publié directement.');
    }

    /**
     * Show form to edit any property.
     */
    public function editProperty(Property $property)
    {
        return view('admin.properties.edit', compact('property'));
    }

    /**
     * Update property details as admin.
     */
    public function updateProperty(Request $request, Property $property)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'neighborhood' => 'required|string|max:255',
            'type' => 'required|in:chambre,studio,appartement',
            'bathroom_type' => 'required|in:privée,partagée',
            'monthly_rent' => 'required|numeric|min:0',
            'public_price' => 'nullable|numeric|min:0',
            'months_advance' => 'required|integer|min:1',
            'photos.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $property->update(array_merge($request->except('photos'), [
            'has_garage' => $request->has('has_garage'),
            'is_furnished' => $request->has('is_furnished'),
        ]));

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('properties', 'public');
                \App\Models\PropertyPhoto::create([
                    'property_id' => $property->id,
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('admin.properties.published')->with('success', 'Le logement et ses médias ont été mis à jour par l\'administration.');
    }

    /**
     * Delete a specific photo as admin.
     */
    public function deletePhoto(\App\Models\PropertyPhoto $photo)
    {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return redirect()->back()->with('success', 'Photo supprimée avec succès.');
    }

    /**
     * Approve and publish a property.
     */
    public function approve(Request $request, Property $property)
    {
        $request->validate([
            'public_price' => 'required|numeric|min:0',
        ]);

        $property->update([
            'public_price' => $request->public_price,
            'status' => 'published',
        ]);

        return redirect()->back()->with('success', 'L\'annonce a été publiée avec succès.');
    }

    /**
     * Reject a property.
     */
    public function reject(Property $property)
    {
        $property->update(['status' => 'refused']);
        return redirect()->back()->with('success', 'L\'annonce a été refusée.');
    }
}
