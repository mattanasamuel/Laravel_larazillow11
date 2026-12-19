<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ListingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'price_from', 'price_to', 'beds', 'baths', 'area_from', 'area_to'
        ]);
        $query = Listing::query();
        if(!empty($filters['price_from'])) $query->where('price', '>', $filters['price_from']);
        if(!empty($filters['price_to'])) $query->where('price', '>', $filters['price_to']);
        if(!empty($filters['beds'])) $query->where('beds', '>', $filters['beds']);
        if(!empty($filters['baths'])) $query->where('baths', '>', $filters['baths']);
        if(!empty($filters['area_from'])) $query->where('area', '>', $filters['area_from']);
        if(!empty($filters['area_to'])) $query->where('area', '>', $filters['area_to']);


        return inertia('Listing/Index',[
            //passo le props
            'filters' => $filters,
            'listings' => $query->paginate(10)->withQueryString(), //il withquerystring applica i filtri a tutte le pagine
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create');
        return inertia('Listing/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        //Listing::create($request->all());
        ;
        $request->user()->listings()->create([ //associo l'utente della richiesta
            ...$request->all(), //unpacking dell'array request nel nuovo array (array_merge function)
            ...$request->validate([
                'beds' => 'required|integer|min:0|max:20',
                'baths' => 'required|integer|min:0|max:20',
                'area' => 'required|integer|min:15|max:1500',
                'city' => 'required|string',
                'code' => 'required|integer',
                'street' => 'required|string',
                'street_nr' => 'required|integer|min:1',
                'price' => 'required|integer|min:1|max:20000000',
            ])
        ]);
        return redirect()
            ->route('listing.index')
            ->with([
                'message' => 'Listing was created!',
                'type' => 'success'
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Listing $listing)
    {
        /*
        if(Auth::user()->cannot('view', $listing))
            abort(403);
        */

        return inertia('Listing/Show',[
            //'listings' => Listing::find($id)
            'listing' => $listing
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Listing $listing)
    {
        Gate::authorize('update', $listing);
        return inertia('Listing/Edit',[
            //'listings' => Listing::find($id)
            'listing' => $listing
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Listing $listing)
    {
        Gate::authorize('update', $listing);
        $listing->update( //aggiorna un model esistente
            $request->validate([
                'beds' => 'required|integer|min:0|max:20',
                'baths' => 'required|integer|min:0|max:20',
                'area' => 'required|integer|min:15|max:1500',
                'city' => 'required|string',
                'code' => 'required',
                'street' => 'required|string',
                'street_nr' => 'required|integer|min:1',
                'price' => 'required|integer|min:1|max:20000000',
            ])
        );
        return redirect()
            ->route('listing.index')
            ->with([
                'message' => 'Listing was updated!',
                'type' => 'success',
                ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Listing $listing)
    {
        Gate::authorize('delete', $listing);
        $addr = $listing->street_nr . ' ' . $listing->street . ', ' . $listing->city;
        $listing->delete();
        return redirect()->back()
            ->with([
                'message' => 'Listing at ' . $addr . ' was deleted!',
                'type' => 'warning',
            ]);
    }
}
