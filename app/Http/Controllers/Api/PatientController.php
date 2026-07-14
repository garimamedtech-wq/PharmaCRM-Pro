<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of patients
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $query = Patient::query();

        // Filter by hospital
        if ($request->has('hospital_id')) {
            $query->byHospital($request->hospital_id);
        }

        // Filter by clinic
        if ($request->has('clinic_id')) {
            $query->where('clinic_id', $request->clinic_id);
        }

        // Filter by gender
        if ($request->has('gender')) {
            $query->byGender($request->gender);
        }

        // Filter by blood group
        if ($request->has('blood_group')) {
            $query->byBloodGroup($request->blood_group);
        }

        // Filter by city
        if ($request->has('city')) {
            $query->byCity($request->city);
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Search by name, email, or phone
        if ($request->has('search')) {
            $query->search($request->search);
        }

        // Filter patients with chronic diseases
        if ($request->has('chronic_diseases') && $request->boolean('chronic_diseases')) {
            $query->withChronicDiseases();
        }

        $patients = $query->with(['hospital', 'clinic', 'primaryDoctor'])
                         ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $patients->items(),
            'pagination' => [
                'total' => $patients->total(),
                'per_page' => $patients->perPage(),
                'current_page' => $patients->currentPage(),
                'last_page' => $patients->lastPage()
            ]
        ]);
    }

    /**
     * Store a newly created patient
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:patients',
            'phone' => 'required|string|unique:patients',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'pincode' => 'required|string',
            'country' => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'emergency_phone' => 'nullable|string',
            'hospital_id' => 'required|exists:hospitals,id',
            'clinic_id' => 'nullable|exists:clinics,id',
            'primary_doctor_id' => 'nullable|exists:doctors,id',
            'medical_history' => 'nullable|string',
            'allergies' => 'nullable|string',
            'chronic_diseases' => 'nullable|string',
            'is_active' => 'boolean',
            'notes' => 'nullable|string'
        ]);

        $validated['registration_date'] = now();
        $patient = Patient::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Patient created successfully',
            'data' => $patient->load(['hospital', 'clinic', 'primaryDoctor'])
        ], 201);
    }

    /**
     * Display the specified patient
     *
     * @param Patient $patient
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Patient $patient)
    {
        $patient->load(['hospital', 'clinic', 'primaryDoctor', 'doctors', 'prescriptions']);

        return response()->json([
            'success' => true,
            'data' => $patient
        ]);
    }

    /**
     * Update the specified patient
     *
     * @param Request $request
     * @param Patient $patient
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'first_name' => 'string|max:255',
            'last_name' => 'string|max:255',
            'email' => 'email|unique:patients,email,' . $patient->id,
            'phone' => 'string|unique:patients,phone,' . $patient->id,
            'date_of_birth' => 'date|before:today',
            'gender' => 'in:male,female,other',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address' => 'string',
            'city' => 'string',
            'state' => 'string',
            'pincode' => 'string',
            'country' => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'emergency_phone' => 'nullable|string',
            'hospital_id' => 'exists:hospitals,id',
            'clinic_id' => 'nullable|exists:clinics,id',
            'primary_doctor_id' => 'nullable|exists:doctors,id',
            'medical_history' => 'nullable|string',
            'allergies' => 'nullable|string',
            'chronic_diseases' => 'nullable|string',
            'is_active' => 'boolean',
            'notes' => 'nullable|string'
        ]);

        $patient->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Patient updated successfully',
            'data' => $patient
        ]);
    }

    /**
     * Remove the specified patient
     *
     * @param Patient $patient
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return response()->json([
            'success' => true,
            'message' => 'Patient deleted successfully'
        ]);
    }
}
