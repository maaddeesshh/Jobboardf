<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobListing;
use App\Http\Requests\JobRequest;



class MyJobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $this->authorize('viewAnyEmployer', JobListing::class);
        return view('my_job.index',
            [
                'jobs' => request()->user()->employer
                    ->jobs()
                    ->with(['employer', 'jobApplications', 'jobApplications.user'])
                    ->get()
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $this->authorize('create', JobListing::class);
        return view('my_job.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JobRequest $request)
    {
        //
        $this->authorize('create', JobListing::class);
        $request->user()->employer->jobs()->create($request->validated());

        return redirect()->route('my-job.index')
            ->with('success', 'Job created successfully.');
    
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
    public function edit(JobListing $my_job)
    {
        //
        $this->authorize('update', $my_job);
        return view('my_job.edit', ['job'=>$my_job]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JobRequest $request, JobListing $myJob)
    {
        //
        $myJob->update($request->validated());
        $this->authorize('update', $myJob);

        return redirect()->route('my-job.index')
            ->with('success', 'Job updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JobListing $myJob)
    {
        //
        $myJob->delete();

        return redirect()->route('my-job.index')
            ->with('success', 'Job deleted.');
    }
}