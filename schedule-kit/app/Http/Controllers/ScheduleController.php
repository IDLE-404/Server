<?php

namespace App\Http\Controllers;

use App\Models\AcademicCalendar;
use App\Models\Group;
use App\Models\Schedule;
use App\Models\Specialty;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $groups = Group::all();
        $specialties = Specialty::all();
        $subjects = Subject::all();
        $types = config('academic.types');

        return view('head_teacher.schedule.create', compact('groups', 'specialties', 'subjects', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'specialty_id' => 'required|exists:specialties,id',
            'week_start' => 'required|date',
            'week_end' => 'required|date|after_or_equal:week_start',
            'code' => 'required|string|max:10',
            'type' => ['required', Rule::in(config('academic.types'))],
            'subject_id' => 'nullable|exists:subjects,id',
        ]);

        AcademicCalendar::create($validatedData);

        return redirect()->route('head_teacher.schedule.create')->with('success', 'Academic calendar entry created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule)
    {
        //
    }
}
