<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return "Car list";
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(string $car)
    {
        return 'Store:'.$car;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $car)
    {
        return 'Show:'.$car;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $car)
    {
        return 'Update:'.$car;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(string $car)
    {
        return 'Delete:'.$car;
    }
}
