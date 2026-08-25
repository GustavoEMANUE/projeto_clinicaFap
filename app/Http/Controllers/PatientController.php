<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $clinicIds = auth()->user()->clinics()->pluck('clinics.id');

        $patients = Patient::whereHas('clinics', function ($query) use ($clinicIds) {
            $query->whereIn('clinics.id', $clinicIds);
        })->get();

        return inertia('Patients/Index', ['patients' => $patients]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Patient::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'nullable|string|max:14',
            'birth_date' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'address' => 'nullable|string|max:255',
            'clinic_id' => 'required|exists:clinics,id',
        ]);

        $patient = Patient::create($validated);
        $patient->clinics()->attach($validated['clinic_id']);

        return redirect()->back();
    }

    public function show(Patient $patient)
    {
        $this->authorize('view', $patient);

        return inertia('Patients/Show', ['patient' => $patient]);
    }

    public function update(Request $request, Patient $patient)
    {
        $this->authorize('update', $patient);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'nullable|string|max:14',
            'birth_date' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'address' => 'nullable|string|max:255',
        ]);

        $patient->update($validated);

        return redirect()->back();
    }

    public function destroy(Patient $patient)
    {
        $this->authorize('update', $patient);

        $patient->delete();

        return redirect()->back();
    }
}