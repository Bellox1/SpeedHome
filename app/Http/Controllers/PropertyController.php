<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    /**
     * Display a listing of the published properties.
     */
    public function index(Request $request)
    {
        $query = Property::where('status', 'published');

        if ($request->has('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $properties = $query->latest()->paginate(12);
        return view('properties.index', compact('properties'));
    }

    /**
     * Display the specified property.
     */
    public function show(Property $property)
    {
        if ($property->status !== 'published' && (!Auth::check() || (Auth::user()->role !== 'admin' && Auth::id() !== $property->user_id))) {
            abort(403);
        }

        return view('properties.show', compact('property'));
    }

    /**
     * Show the form for creating a new property.
     */
    public function create()
    {
        return view('owner.properties.create');
    }

    /**
     * Store a newly created property.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'neighborhood' => 'required|string|max:255',
            'type' => 'required|in:chambre,studio,appartement',
            'monthly_rent' => 'required|numeric|min:0',
            'months_advance' => 'required|integer|min:1',
            'photos' => 'required|array|min:2',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'photos.min' => 'Vous devez fournir au moins 2 photos réelles du logement.',
            'months_advance.required' => 'Le nombre de mois d\'avance est obligatoire.',
        ]);

        $property = Property::create([
            'title' => $request->title,
            'description' => $request->description,
            'city' => $request->city,
            'neighborhood' => $request->neighborhood,
            'university_proximity' => $request->university_proximity,
            'type' => $request->type,
            'rooms' => $request->rooms ?? 1,
            'bathroom_type' => $request->bathroom_type,
            'has_garage' => $request->has('has_garage'),
            'is_furnished' => $request->has('is_furnished'),
            'monthly_rent' => $request->monthly_rent,
            'months_advance' => $request->months_advance,
            'deposit_amount' => $request->deposit_amount,
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('properties', 'public');
                PropertyPhoto::create([
                    'property_id' => $property->id,
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('owner.dashboard')->with('success', 'Votre annonce a été soumise et est en attente de validation par un administrateur.');
    }

    /**
     * Show the form for editing the specified property.
     */
    public function edit(Property $property)
    {
        if (Auth::id() !== $property->user_id) {
            abort(403);
        }

        return view('owner.properties.edit', compact('property'));
    }

    /**
     * Update the specified property.
     */
    public function update(Request $request, Property $property)
    {
        if (Auth::id() !== $property->user_id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'neighborhood' => 'required|string|max:255',
            'type' => 'required|in:chambre,studio,appartement',
            'bathroom_type' => 'required|in:privée,partagée',
            'monthly_rent' => 'required|numeric|min:0',
            'months_advance' => 'required|integer|min:1',
            'photos.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120', // Increased limit for student convenience
        ]);

        $property->update([
            'title' => $request->title,
            'description' => $request->description,
            'city' => $request->city,
            'neighborhood' => $request->neighborhood,
            'university_proximity' => $request->university_proximity,
            'type' => $request->type,
            'rooms' => $request->rooms ?? 1,
            'bathroom_type' => $request->bathroom_type,
            'has_garage' => $request->has('has_garage'),
            'is_furnished' => $request->has('is_furnished'),
            'monthly_rent' => $request->monthly_rent,
            'months_advance' => $request->months_advance,
            'deposit_amount' => $request->deposit_amount ?? 0,
            'status' => 'pending', 
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('properties', 'public');
                PropertyPhoto::create([
                    'property_id' => $property->id,
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('owner.dashboard')->with('success', 'Votre annonce a été mise à jour et envoyée pour vérification.');
    }

    /**
     * Delete a specific photo.
     */
    public function deletePhoto(PropertyPhoto $photo)
    {
        $property = $photo->property;
        if (Auth::id() !== $property->user_id) {
            abort(403);
        }

        \Illuminate\Support\Facades\Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return redirect()->back()->with('success', 'Photo supprimée avec succès.');
    }

    /**
     * Mark a property as rented.
     */
    public function markAsRented(Property $property)
    {
        if (Auth::id() !== $property->user_id) {
            abort(403);
        }

        $property->update(['status' => 'rented']);

        return redirect()->back()->with('success', 'Le logement a été marqué comme loué.');
    }

    /**
     * List owner's properties.
     */
    public function myDashboard()
    {
        $properties = Auth::user()->properties()->latest()->get();
        return view('owner.dashboard', compact('properties'));
    }
}
