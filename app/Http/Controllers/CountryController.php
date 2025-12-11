<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $countries = ['Russia', 'USA', 'China'];
        return response()->json([
            'message' => 'Country list',
            'data' => ['countries' => $countries],
            'error' => false
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string']);

        $country = $request->input('name');

        return response()->json([
            'message' => "$country created",
            'data' => ['country' => $country]
        ], 201);
    }

    public function show($country)
    {
        return response()->json([
            'message' => 'Country details',
            'data' => ['country' => $country]
        ], 200);
    }

    public function update(Request $request, $country)
    {
        return response()->json([
            'message' => "$country updated"
        ], 200);
    }

    public function destroy($country)
    {
        return response()->json([
            'message' => "$country deleted"
        ], 200);
    }
}
