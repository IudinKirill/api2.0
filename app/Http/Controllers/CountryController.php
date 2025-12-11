<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = ['Russia', 'USA', 'China'];
        return response()->json([
            'message' => 'Country list',
            'data' =>[
               'countries' => $countries
            ],
            'error' => false
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(string $country)
    {
        return response()->json(
            ["$country created"]
        , 204);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $country)
    {
                return response()->json(
            ["country: $country"]
        , 204);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $country)
    {
                return response()->json(
            ["$country updated"]
        , 204);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(string $country)
    {
        return response()->json(
            ["$country deleted"]
        , 204);
    }
}
