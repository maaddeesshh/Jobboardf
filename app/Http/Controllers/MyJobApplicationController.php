<?php

namespace App\Http\Controllers;
use app\Models\User;

use Illuminate\Http\Request;

class MyJobApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        
        
            return view('My_Job_Application.index', [
                'applications' => request()->user()
                    ->jobApplications()
                    ->with([
                        'job' => fn($query) => $query->withCount('jobApplications')
                            ->withAvg('jobApplications', 'expected_salary')
                    ])
                    ->latest()
                    ->get(),
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        $application = \App\Models\JobApplication::findOrFail($id);

        if ($application->user_id !== request()->user()->id) {
            abort(403);
        }

        $application->delete();

        return redirect()->route('my-job-applications.index')
            ->with('success', 'Application deleted.');
    }
}