<?php

namespace App\Http\Controllers;

use App\Models\ByCurriculum;
use App\Models\CourseSemesterPlan;
use App\Models\CurrentAcademicYear;
use App\Models\Curriculum;
use App\Models\Group;
use App\Models\Module;
use App\Models\Semester;
use App\Models\Specialty;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CurriculumController extends Controller
{
    public function index(){
        return view("head_teacher.plan.index");
    } 

    public function create(){
        $specialty = Specialty::all();
        $groups = Group::all();
        $module = Module::all();
        $subject = Subject::all();
        $teacher = Teacher::all();
        
        return view("head_teacher.plan.curriculum_form", 
            compact('specialty', 'groups', 'module', 'subject', 'teacher'));
    }

    // public function store(Request $request)
    // {
    //     // dd($request->all());

    //     $validated = $request->validate([
    //         'specialty_id' => 'required|exists:specialties,id',
    //         'group_id' => 'required|exists:groups,id',
    //         'module_id' => 'required|exists:modules,id',
    //         'subject_id' => 'required|exists:subjects,id',
    //         'teacher_id' => 'required|exists:teachers,id',
    //         'period_start_year' => 'nullable|date',
    //         'period_end_year' => 'nullable|date',

    //         'control_work_hours' => 'nullable|numeric',
    //         'hours_by_year' => 'nullable|numeric',

    //         // course_semester_plan
    //         'exams_bysemester' => 'nullable|numeric',
    //         'pass_bysemester' => 'nullable|numeric',
    //         'coursework_bysemester' => 'nullable|numeric',

    //         // by_curriculum
    //         'credits_rup' => 'nullable|numeric',
    //         'total_hours_rup' => 'nullable|numeric',
    //         'theory_hours_rup' => 'nullable|numeric',
    //         'lab_practical_hours_rup' => 'nullable|numeric',
    //         'coursework_rup' => 'nullable|numeric',
    //         'internship_rup' => 'nullable|numeric',

    //         // current_academic_year
    //         'total_hours_current_year' => 'nullable|numeric',
    //         'theoretical_hours_current_year' => 'nullable|numeric',
    //         'lab_practical_hours_current_year' => 'nullable|numeric',
    //         'coursework_current_year' => 'nullable|numeric',
    //         'internship_current_year' => 'nullable|numeric',

    //         // semester (1 семестр)
    //         'number_semester1' => 'required|integer|min:1',
    //         'weeks_count_sem1' => 'nullable|numeric',
    //         'weekly_hours_sem1' => 'nullable|numeric',
    //         'total_hours_sem1' => 'nullable|numeric',
    //         'theoretical_hours_sem1' => 'nullable|numeric',
    //         'lab_practical_hours_sem1' => 'nullable|numeric',
    //         'of_which_term_paper_project_sem1' => 'nullable|numeric',
    //         'project_paper_review_sem1' => 'nullable|numeric',
    //         'internship_sem1' => 'nullable|numeric',
    //         'consultations_sem1' => 'nullable|numeric',
    //         'exams_sem1' => 'nullable|numeric',

    //         'period_start_sem1' => 'nullable|date',
    //         'period_end_sem1'   => 'nullable|date',

    //         // semester (2 семестр)
    //         'number_semester2' => 'required|integer|min:1',
    //         'weeks_count_sem2' => 'nullable|numeric',
    //         'weekly_hours_sem2' => 'nullable|numeric',
    //         'total_hours_sem2' => 'nullable|numeric',
    //         'theoretical_hours_sem2' => 'nullable|numeric',
    //         'lab_practical_hours_sem2' => 'nullable|numeric',
    //         'of_which_term_paper_project_sem2' => 'nullable|numeric',
    //         'project_paper_review_sem2' => 'nullable|numeric',
    //         'internship_sem2' => 'nullable|numeric',
    //         'consultations_sem2' => 'nullable|numeric',
    //         'exams_sem2' => 'nullable|numeric',


    //         'period_start_sem2' => 'nullable|date',
    //         'period_end_sem2'   => 'nullable|date',
    //     ]);
    //     dd($validated);
    //     DB::beginTransaction();

    //     try {
            
    //         // === 1. создаём учебный план ===
    //         $curriculum = Curriculum::create([
    //             'specialty_id' => $validated['specialty_id'],
    //             'group_id' => $validated['group_id'],
    //             'module_id' => $validated['module_id'],
    //             'subject_id' => $validated['subject_id'],
    //             'teacher_id' => $validated['teacher_id'],
    //             'control_work_hours' => $validated['control_work_hours'] ?? null,
    //             'hours_by_year' => $validated['hours_by_year'] ?? null,
    //             'period_start_year' => $validated['period_start_year'] ?? null,
    //             'period_end_year' => $validated['period_end_year'] ?? null,
    //         ]);
            
    //         // === создаём таблицы, которые заполняются при сохранении плана ===
    //         $curriculum -> courseSemesterPlan() -> create([

    //             'exams' => $validated['exams_bysemester'] ?? null,
    //             'pass' => $validated['pass_bysemester'] ?? null,
    //             'coursework' => $validated['coursework_bysemester'] ?? null,
                                
    //         ]);

    //         $curriculum -> byCurriculum() -> create([
    //             'credits' => $validated['credits_rup'] ?? null,
    //             'total_hours' => $validated['total_hours_rup'] ?? null,
    //             'theory_hours' => $validated['theory_hours_rup'] ?? null,
    //             'lab_practical_hours' => $validated['lab_practical_hours_rup'] ?? null,
    //             'coursework' => $validated['coursework_rup'] ?? null,
    //             'internship' => $validated['internship_rup'] ?? null,       
    //         ]);

    //         $curriculum -> currentAcademicYear() -> create([
    //             'total_hours' => $validated['total_hours_current_year'] ?? null,
    //             'theoretical_hours' => $validated['theoretical_hours_current_year'] ?? null,
    //             'lab_practical_hours' => $validated['lab_practical_hours_current_year'] ?? null,
    //             'coursework' => $validated['coursework_current_year'] ?? null,
    //             'internship' => $validated['internship_current_year'] ?? null,
    //         ]);


    //         // === 2. создаём семестры через связь ===
    //         $curriculum->semesters()->create([
    //             'number_semester' => $validated['number_semester1'],
    //             'weeks_count' => $validated['weeks_count_sem1'] ?? null,
    //             'weekly_hours' => $validated['weekly_hours_sem1'] ?? null,
    //             'total_hours' => $validated['total_hours_sem1'] ?? null,
    //             'theoretical_hours' => $validated['theoretical_hours_sem1'] ?? null,
    //             'lab_practical_hours' => $validated['lab_practical_hours_sem1'] ?? null,
    //             'of_which_term_paper_project' => $validated['of_which_term_paper_project_sem1'] ?? null,
    //             'internship' => $validated['internship_sem1'] ?? null,
    //             'consultations' => $validated['consultations_sem1'] ?? null,
    //             'exams' => $validated['exams_sem1'] ?? null,

    //             'start_date' => $validated['period_start_sem1'] ?? null,
    //             'end_date'   => $validated['period_end_sem1'] ?? null,
    //         ]);

    //         $curriculum->semesters()->create([
    //             'number_semester' => $validated['number_semester2'],
    //             'weeks_count' => $validated['weeks_count_sem2'] ?? null,
    //             'weekly_hours' => $validated['weekly_hours_sem2'] ?? null,
    //             'total_hours' => $validated['total_hours_sem2'] ?? null,
    //             'theoretical_hours' => $validated['theoretical_hours_sem2'] ?? null,
    //             'lab_practical_hours' => $validated['lab_practical_hours_sem2'] ?? null,
    //             'of_which_term_paper_project' => $validated['of_which_term_paper_project_sem2'] ?? null,
    //             'internship' => $validated['internship_sem2'] ?? null,
    //             'consultations' => $validated['consultations_sem2'] ?? null,
    //             'exams' => $validated['exams_sem2'] ?? null,

    //             'start_date' => $validated['period_start_sem2'] ?? null,
    //             'end_date'   => $validated['period_end_sem2'] ?? null,
    //         ]);

    //         DB::commit();

    //         return redirect()->route('curricula.index')->with('success', 'Учебный план успешно создан');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return back()->withErrors(['error' => 'Ошибка сохранения: ' . $e->getMessage()]);
    //     }
    // }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'specialty_id' => 'required|exists:specialties,id',
            'group_id' => 'required|exists:groups,id',
            'module_id' => 'required|exists:modules,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'period_start_year' => 'nullable|date',
            'period_end_year' => 'nullable|date',
            'control_work_hours' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'hours_by_year' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'exams_bysemester' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'pass_bysemester' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'coursework_bysemester' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'credits_rup' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'total_hours_rup' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'theory_hours_rup' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'lab_practical_hours_rup' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'coursework_rup' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'internship_rup' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'total_hours_current_year' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'theoretical_hours_current_year' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'lab_practical_hours_current_year' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'coursework_current_year' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'internship_current_year' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'number_semester1' => 'required|integer|min:1',
            'weeks_count_sem1' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'weekly_hours_sem1' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'total_hours_sem1' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'theoretical_hours_sem1' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'lab_practical_hours_sem1' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'of_which_term_paper_project_sem1' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'project_paper_review_sem1' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'internship_sem1' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'consultations_sem1' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'exams_sem1' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'period_start_sem1' => 'nullable|date',
            'period_end_sem1' => 'nullable|date',
            'number_semester2' => 'required|integer|min:1',
            'weeks_count_sem2' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'weekly_hours_sem2' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'total_hours_sem2' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'theoretical_hours_sem2' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'lab_practical_hours_sem2' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'of_which_term_paper_project_sem2' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'project_paper_review_sem2' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'internship_sem2' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'consultations_sem2' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'exams_sem2' => 'nullable|numeric|regex:/^\d{1,5}(\.\d{1})?$/',
            'period_start_sem2' => 'nullable|date',
            'period_end_sem2' => 'nullable|date',
        ]);

        DB::beginTransaction();
        try {
            $curriculum = Curriculum::create([
                'specialty_id' => $validated['specialty_id'],
                'group_id' => $validated['group_id'],
                'module_id' => $validated['module_id'],
                'subject_id' => $validated['subject_id'],
                'teacher_id' => $validated['teacher_id'],
                'control_work_hours' => $validated['control_work_hours'] ?? null,
                'hours_by_year' => $validated['hours_by_year'] ?? null,
                'period_start_year' => $validated['period_start_year'] ?? null,
                'period_end_year' => $validated['period_end_year'] ?? null,
            ]);

            $curriculum->courseSemesterPlan()->create([
                'exams' => $validated['exams_bysemester'] ?? null,
                'pass' => $validated['pass_bysemester'] ?? null,
                'coursework' => $validated['coursework_bysemester'] ?? null,
            ]);

            $curriculum->byCurriculum()->create([
                'credits' => $validated['credits_rup'] ?? null,
                'total_hours' => $validated['total_hours_rup'] ?? null,
                'theory_hours' => $validated['theory_hours_rup'] ?? null,
                'lab_practical_hours' => $validated['lab_practical_hours_rup'] ?? null,
                'coursework' => $validated['coursework_rup'] ?? null,
                'internship' => $validated['internship_rup'] ?? null,
            ]);

            $curriculum->currentAcademicYear()->create([
                'total_hours' => $validated['total_hours_current_year'] ?? null,
                'theoretical_hours' => $validated['theoretical_hours_current_year'] ?? null,
                'lab_practical_hours' => $validated['lab_practical_hours_current_year'] ?? null,
                'coursework' => $validated['coursework_current_year'] ?? null,
                'internship' => $validated['internship_current_year'] ?? null,
            ]);

            $curriculum->semesters()->create([
                'number_semester' => $validated['number_semester1'],
                'weeks_count' => $validated['weeks_count_sem1'] ?? null,
                'weekly_hours' => $validated['weekly_hours_sem1'] ?? null,
                'total_hours' => $validated['total_hours_sem1'] ?? null,
                'theoretical_hours' => $validated['theoretical_hours_sem1'] ?? null,
                'lab_practical_hours' => $validated['lab_practical_hours_sem1'] ?? null,
                'of_which_term_paper_project' => $validated['of_which_term_paper_project_sem1'] ?? null,
                'project_paper_review' => $validated['project_paper_review_sem1'] ?? null,
                'internship' => $validated['internship_sem1'] ?? null,
                'consultations' => $validated['consultations_sem1'] ?? null,
                'exams' => $validated['exams_sem1'] ?? null,
                'start_date' => $validated['period_start_sem1'] ?? null,
                'end_date' => $validated['period_end_sem1'] ?? null,
            ]);

            $curriculum->semesters()->create([
                'number_semester' => $validated['number_semester2'],
                'weeks_count' => $validated['weeks_count_sem2'] ?? null,
                'weekly_hours' => $validated['weekly_hours_sem2'] ?? null,
                'total_hours' => $validated['total_hours_sem2'] ?? null,
                'theoretical_hours' => $validated['theoretical_hours_sem2'] ?? null,
                'lab_practical_hours' => $validated['lab_practical_hours_sem2'] ?? null,
                'of_which_term_paper_project' => $validated['of_which_term_paper_project_sem2'] ?? null,
                'project_paper_review' => $validated['project_paper_review_sem2'] ?? null,
                'internship' => $validated['internship_sem2'] ?? null,
                'consultations' => $validated['consultations_sem2'] ?? null,
                'exams' => $validated['exams_sem2'] ?? null,
                'start_date' => $validated['period_start_sem2'] ?? null,
                'end_date' => $validated['period_end_sem2'] ?? null,
            ]);

            DB::commit();
            return redirect()->route('curricula.index')->with('success', 'Учебный план успешно создан');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Ошибка сохранения: ' . $e->getMessage() . "\nStack trace: " . $e->getTraceAsString());
            return back()->withErrors(['error' => 'Ошибка сохранения: ' . $e->getMessage()]);
        }
    }

}
