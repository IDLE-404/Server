<?php

namespace App\Http\Controllers;

use App\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SpecialtyController extends Controller
{
    public function index()
    {
        $specialties = Specialty::all();
        return view('head_teacher.specialties.index', compact('specialties'));
    }

    public function create()
    {
        return view('head_teacher.specialties.create_specialty');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'specialty_index' => 'required|string|max:255|unique:specialties',
            'specialty_name' => 'required|string|max:255',
            'qualification_index' => 'required|string|max:255',
            'qualification_name' => 'required|string|max:255',
            'duration_months' => 'required|integer|min:1',
            'code' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Specialty::create($request->all());

        return redirect()->route('specialties.create')->with('success', 'Специальность успешно добавлена.');
    }

    public function edit(Specialty $specialty)
    {
        return view('head_teacher.specialties.edit_specialty', compact('specialty'));
    }

    public function update(Request $request, Specialty $specialty)
    {
        $validator = Validator::make($request->all(), [
            'specialty_index' => 'required|string|max:255|unique:specialties,specialty_index,' . $specialty->id,
            'specialty_name' => 'required|string|max:255',
            'qualification_index' => 'required|string|max:255',
            'qualification_name' => 'required|string|max:255',
            'duration_months' => 'required|integer|min:1',
            'code' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $specialty->update($request->all());

        return redirect()->route('specialties.index')->with('success', 'Специальность успешно обновлена.');
    }

    public function destroy(Specialty $specialty)
    {
        $specialty->delete();
        return redirect()->route('specialties.index')->with('success', 'Специальность успешно удалена.');
    }
}