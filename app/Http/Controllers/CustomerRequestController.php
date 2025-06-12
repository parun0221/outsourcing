<?php

namespace App\Http\Controllers;

use App\Models\CustomerRequest;
use App\Http\Requests\StoreCustomerRequestRequest;
use App\Http\Requests\UpdateCustomerRequestRequest;
use App\Models\CustomerCriteriaWeight;
use App\Models\CustomerRequestPosition;
use App\Models\CustomerRequestPreference;
use App\Models\CustomerRequestSkill;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Skill;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CustomerRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customerId = Auth::user()->customer->id; // Ambil ID user yang sedang login

        $requests = CustomerRequest::with(['preferences', 'skills', 'positions', 'weights'])
            ->where('customer_id', $customerId)
            ->latest()
            ->get();

        return view('Client_views.client.request', compact('requests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'interested_positions' => 'required|array',
            'skills' => 'required|array',
            'experience' => 'required|numeric',
            'work_preference' => 'required|string',
            'education' => 'required|numeric',
            'priorities' => 'required|array',
            'priorities.skills' => 'required|numeric',
            'priorities.education' => 'required|numeric',
            'priorities.preference' => 'required|numeric',
            'priorities.experience' => 'required|numeric',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
        ]);
    
        $priorities = [
            'skills' => $request->priorities['skills'],
            'education' => $request->priorities['education'],
            'preference' => $request->priorities['preference'],
            'experience' => $request->priorities['experience'],
        ];
        $weights = $this->calculateAHPWeights($priorities);
    
        if ($request->action === 'preview') {
            // Logika PREVIEW saja
            $employees = Employee::with(['employeeInfo', 'preference', 'skills'])->get();
            $ranked = [];
    
            foreach ($employees as $employee) {
                $pref = $employee->preference;
                $info = $employee->employeeInfo;
    
                if (!$pref || !$info) continue;
    
                if (!in_array($pref->desired_position, $request->interested_positions) &&
                    !array_intersect($request->interested_positions, explode(',', $pref->other_interested_positions ?? ''))) {
                    continue;
                }
    
                $employeeSkillIds = $employee->skills->pluck('id')->toArray();
                $skillMatch = count(array_intersect($request->skills, $employeeSkillIds));
                $skillScore = $skillMatch / max(1, count($request->skills));
                $educationScore = min(1, $info->education / max(1, $request->education));
                $experienceScore = min(1, $info->works_experience / max(1, $request->experience));
                $preferenceScore = (strtolower($request->work_preference) === strtolower($pref->work_type) || strtolower($pref->work_type) === 'both') ? 1 : 0.5;
    
                $totalScore =
                    ($skillScore * $weights['skills']) +
                    ($educationScore * $weights['education']) +
                    ($experienceScore * $weights['experience']) +
                    ($preferenceScore * $weights['preference']);
    
                $ranked[] = [
                    'employee' => $employee,
                    'score' => round($totalScore, 4),
                    'skillScore' => round($skillScore, 2),
                    'educationScore' => round($educationScore, 2),
                    'experienceScore' => round($experienceScore, 2),
                    'preferenceScore' => round($preferenceScore, 2),
                ];
            }
    
            usort($ranked, fn($a, $b) => $b['score'] <=> $a['score']);
    
            return view('Client_Views.Client.indexxtest', compact('ranked', 'weights'));
        }
    
        // Logika STORE (submit)
        $customerRequest = CustomerRequest::create([
            'customer_id' => Auth::user()->customer->id,
            'title' => $request->title,
            'description' => $request->description,
        ]);
    
        foreach ($request->interested_positions as $position) {
            CustomerRequestPosition::create([
                'customer_request_id' => $customerRequest->id,
                'position_name' => $position,
            ]);
        }
    
        foreach ($request->skills as $skillId) {
            CustomerRequestSkill::create([
                'customer_request_id' => $customerRequest->id,
                'skill_id' => $skillId,
            ]);
        }
    
        CustomerRequestPreference::create([
            'customer_request_id' => $customerRequest->id,
            'preference' => $request->work_preference,
            'experience' => $request->experience,
            'education' => $request->education,
        ]);
    
        CustomerCriteriaWeight::create([
            'customer_request_id' => $customerRequest->id,
            'skill_weight' => $weights['skills'],
            'education_weight' => $weights['education'],
            'preference_weight' => $weights['preference'],
            'experience_weight' => $weights['experience'],
        ]);
    
        return redirect()->route('recomendation.show', $customerRequest->id);
    }
    
    private function calculateAHPWeights(array $priorities)
    {
        $criteria = array_values($priorities);
        $n = count($criteria);
        $matrix = [];

        // Matriks perbandingan
        for ($i = 0; $i < $n; $i++) {
            $matrix[$i] = [];
            for ($j = 0; $j < $n; $j++) {
                $matrix[$i][$j] = $i === $j ? 1 : $criteria[$i] / $criteria[$j];
            }
        }

        // Jumlah kolom
        $colSums = array_fill(0, $n, 0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        // Normalisasi
        $normalizedMatrix = [];
        for ($i = 0; $i < $n; $i++) {
            $normalizedMatrix[$i] = [];
            for ($j = 0; $j < $n; $j++) {
                $normalizedMatrix[$i][$j] = $matrix[$i][$j] / $colSums[$j];
            }
        }

        // Hitung rata-rata baris (bobot akhir)
        $weights = [];
        for ($i = 0; $i < $n; $i++) {
            $weights[$i] = array_sum($normalizedMatrix[$i]) / $n;
        }

        return array_combine(array_keys($priorities), $weights);
    }


public function recomendation($customerRequest)
{
    $request = CustomerRequest::findOrFail($customerRequest);
    $weights = CustomerCriteriaWeight::where('customer_request_id', $request->id)->first();
    $preferences = CustomerRequestPreference::where('customer_request_id', $request->id)->first();

    $requiredSkillIds = CustomerRequestSkill::where('customer_request_id', $request->id)->pluck('skill_id')->toArray();
    $preferredPositions = CustomerRequestPosition::where('customer_request_id', $request->id)->pluck('position_name')->toArray();

    $employees = Employee::with(['employeeInfo', 'preference', 'skills'])->get();
    $ranked = [];

    foreach ($employees as $employee) {
        $pref = $employee->preference;
        $info = $employee->employeeInfo;

        if (!$pref || !$info) continue;

        // Cek posisi
        if (!in_array($pref->desired_position, $preferredPositions) &&
            !array_intersect($preferredPositions, explode(',', $pref->other_interested_positions ?? ''))) {
            continue;
        }

        // 🎯 SKILL SCORE
        $employeeSkillIds = $employee->skills->pluck('id')->toArray();
        $skillMatch = count(array_intersect($requiredSkillIds, $employeeSkillIds));
        $skillScore = $skillMatch / max(1, count($requiredSkillIds));

        // 🎯 EDUCATION SCORE (semakin tinggi lebih baik)
        $educationRequested = $preferences->education;
        $educationEmployee = $info->education; // pastikan kolom ini sesuai di model
        $educationScore = min(1, $info->education / max(1, $preferences->education));



        // 🎯 EXPERIENCE SCORE
        $expRequested = $preferences->experience;
        $expEmployee = $info->works_experience;
        $experienceScore = min(1, $info->works_experience / max(1, $request->experience));

        // 🎯 PREFERENCE SCORE (cocok atau tidak dengan lokasi kerja)
        $prefRequested = strtolower($preferences->preference);
        $prefEmployee = strtolower($pref->work_type); // ex: 'remote', 'on-site', 'both'
        $preferenceScore = ($prefRequested === $prefEmployee || $prefEmployee === 'both') ? 1 : 0.5;

        // 🧮 TOTAL SCORE = bobot AHP * skor masing-masing
        $totalScore =
            ($skillScore * $weights->skill_weight) +
            ($educationScore * $weights->education_weight) +
            ($experienceScore * $weights->experience_weight) +
            ($preferenceScore * $weights->preference_weight);

        $ranked[] = [
            'employee' => $employee,
            'score' => round($totalScore, 4),
            'skillScore' => round($skillScore, 2),
            'educationScore' => round($educationScore, 2),
            'experienceScore' => round($experienceScore, 2),
            'preferenceScore' => round($preferenceScore, 2),
        ];
    }

    // Urutkan berdasarkan skor tertinggi
    usort($ranked, fn($a, $b) => $b['score'] <=> $a['score']);

    return view('Client_Views.Client.indexx', compact('ranked', 'request'));
}


public function filter(Request $request)
{
    $query = Employee::with(['user', 'skills', 'preference', 'employeeInfo']);

    if ($request->filled('skills')) {
        $skillIds = (array) $request->skills;
        if (count($skillIds)) {
            $query->whereHas('skills', function ($q) use ($skillIds) {
                $q->whereIn('skills.id', $skillIds);
            });
        }
    }

    if ($request->filled('experience')) {
        $query->whereHas('employeeInfo', fn($q) =>
            $q->where('works_experience', $request->experience)
        );
    }

    if ($request->filled('education')) {
        $query->whereHas('employeeInfo', fn($q) =>
            $q->where('education', $request->education)
        );
    }

    if ($request->filled('preference')) {
        $query->whereHas('preference', fn($q) =>
            $q->where('work_preference', $request->preference)
        );
    }

    if ($request->filled('city')) {
        $query->whereHas('employeeInfo', fn($q) =>
            $q->where('city', $request->city)
        );
    }

    // Gunakan paginate alih-alih get
    $employees = $query->paginate(3); // 10 data per halaman

    return view('client_views.partials.filtered-employees', compact('employees'))->render();
}

    /**
     * Display the specified resource.

    /**
     * Display the specified resource.
     */
    public function show(CustomerRequest $customerRequest)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerRequest $customerRequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCustomerRequestRequest $request, CustomerRequest $customerRequest)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerRequest $customerRequest)
    {
        //
    }
}
