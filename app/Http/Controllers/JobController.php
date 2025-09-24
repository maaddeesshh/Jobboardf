<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Auth\Authenticatable;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', JobListing::class);
        $jobs = JobListing::query();

        $jobs->when(request('search'), function ($query) {
            $query->where(function ($query) {
                $query->where('title', 'like', '%' . request('search') . '%')
                    ->orWhere('description', 'like', '%' . request('search') . '%')
                    ->orWhereHas('employer', function ($query) {
                        $query->where('company_name', 'like', '%' . request('search') . '%');
                    });
            });
        })->when(request('company'), function ($query) {
            $query->whereHas('employer', function ($query) {
                $query->where('company_name', 'like', '%' . request('company') . '%');
            });
        })->when(request('min_salary'), function ($query) {
            $query->where('salary', '>=', request('min_salary'));
        })->when(request('max_salary'), function ($query) {
            $query->where('salary', '<=', request('max_salary'));
        })->when(request('experience_level'), function ($query) {
            $query->where('experience_level', request('experience_level'));
        })->when(request('category'), function ($query) {
            $query->where('category', request('category'));
        });
        
        $jobs = $jobs->latest()->get(); 

        return view('jobs.index', ['jobs' => $jobs]);
    }

    // public function index(Request $request)
    // {
        //
        // $jobs = JobListing::all();
        // return view('Jobs.index',
        // ['jobs' => $jobs]);
    //     $jobs = JobListing::query();

    //     $jobs->when(request('search'), function ($query) {
    //         $query->where('title', 'like', '%' . request('search') . '%')
    //             ->orWhere('description', 'like', '%' . request('search') . '%');
    //     });
    //     $jobs = $jobs->get(); 

    //     return view('jobs.index', ['jobs' => $jobs]);
    // }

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
       
        $job = JobListing::findOrFail($id);
        $this->authorize('view', $job);
        $otherJobs = JobListing::where('employer_id', $job->employer_id)
            ->where('id', '!=', $job->id)
            ->get();
        return view('jobs.show', [
            'job' => $job,
            'otherJobs' => $otherJobs,
        ]);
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