<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
// use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class EmployerController extends Controller
{
    // use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {
        $this->authorizeResource(Employer::class, 'employer');
    }

    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('employer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // $request->validate([
        //     'company_name' => 'required|string|max:255',
        // ]);
 
        // $request->user()->employer()->create($request->all());

        $request->user()->employer()->create($request->validate(
            ['company_name' => 'required|string|max:255']
        ));

        return redirect()->route('jobs.index')->with('success', 'Employer created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}