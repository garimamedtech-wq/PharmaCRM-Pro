<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of the doctors
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $query = Doctor::query();

        // Filter by hospital
        if ($request->has('hospital_id')) {
            $query->where('hospital_id', $request->hospital_id);
        }

        // Filter by clinic
        if ($request->has('clinic_id')) {
            $query->where('clinic_id', $request->clinic_id);
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Search by name or email
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $doctors = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $doctors->items(),
            'pagination' => [
                'total' => $doctors->total(),
                'per_page' => $doctors->perPage(),
                'current_page' => $doctors->currentPage(),
                'last_page' => $doctors->lastPage()
            ]
        ]);
    }

    /**
     * Store a newly created doctor
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors',
            'phone' => 'required|string|unique:doctors',
            'specialization' => 'required|string',
            'qualification' => 'required|string',
            'registration_number' => 'required|string|unique:doctors',
            'hospital_id' => 'nullable|exists:hospitals,id',
            'clinic_id' => 'nullable|exists:clinics,id',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'pincode' => 'nullable|string',
            'is_active' => 'boolean',
            'notes' => 'nullable|string'
        ]);

        $doctor = Doctor::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Doctor created successfully',
            'data' => $doctor
        ], 201);
    }

    /**
     * Display the specified doctor
     *
     * @param Doctor $doctor
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Doctor $doctor)
    {
        return response()->json([
            'success' => true,
            'data' => $doctor->load(['hospital', 'clinic', 'patients'])
        ]);
    }

    /**
     * Update the specified doctor
     *
     * @param Request $request
     * @param Doctor $doctor
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'string|max:255',
            'email' => 'email|unique:doctors,email,' . $doctor->id,
            'phone' => 'string|unique:doctors,phone,' . $doctor->id,
            'specialization' => 'string',
            'qualification' => 'string',
            'registration_number' => 'string|unique:doctors,registration_number,' . $doctor->id,
            'hospital_id' => 'nullable|exists:hospitals,id',
            'clinic_id' => 'nullable|exists:clinics,id',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'pincode' => 'nullable|string',
            'is_active' => 'boolean',
            'notes' => 'nullable|string'
        ]);

        $doctor->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Doctor updated successfully',
            'data' => $doctor
        ]);
    }

    /**
     * Remove the specified doctor
     *
     * @param Doctor $doctor
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Doctor deleted successfully'
        ]);
    }
}
