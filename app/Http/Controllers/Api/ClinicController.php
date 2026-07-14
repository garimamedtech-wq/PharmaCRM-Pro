<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use Illuminate\Http\Request;

class ClinicController extends Controller
{
    /**
     * Display a listing of clinics
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $query = Clinic::query();

        // Filter by hospital
        if ($request->has('hospital_id')) {
            $query->where('hospital_id', $request->hospital_id);
        }

        // Filter by city
        if ($request->has('city')) {
            $query->byCity($request->city);
        }

        // Filter by clinic type
        if ($request->has('type')) {
            $query->byType($request->type);
        }

        // Filter by specialization
        if ($request->has('specialization')) {
            $query->bySpecialization($request->specialization);
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Search by name, email, or phone
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $clinics = $query->with('hospital')->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $clinics->items(),
            'pagination' => [
                'total' => $clinics->total(),
                'per_page' => $clinics->perPage(),
                'current_page' => $clinics->currentPage(),
                'last_page' => $clinics->lastPage()
            ]
        ]);
    }

    /**
     * Store a newly created clinic
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:clinics',
            'email' => 'nullable|email|unique:clinics',
            'phone' => 'required|string|unique:clinics',
            'hospital_id' => 'required|exists:hospitals,id',
            'clinic_type' => 'required|in:general,specialized,multi-specialty',
            'specialization' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'pincode' => 'required|string',
            'timing_open' => 'nullable|date_format:H:i',
            'timing_close' => 'nullable|date_format:H:i',
            'capacity' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'notes' => 'nullable|string'
        ]);

        $clinic = Clinic::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Clinic created successfully',
            'data' => $clinic->load('hospital')
        ], 201);
    }

    /**
     * Display the specified clinic
     *
     * @param Clinic $clinic
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Clinic $clinic)
    {
        $clinic->load(['hospital', 'doctors', 'patients']);

        return response()->json([
            'success' => true,
            'data' => $clinic
        ]);
    }

    /**
     * Update the specified clinic
     *
     * @param Request $request
     * @param Clinic $clinic
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Clinic $clinic)
    {
        $validated = $request->validate([
            'name' => 'string|max:255|unique:clinics,name,' . $clinic->id,
            'email' => 'nullable|email|unique:clinics,email,' . $clinic->id,
            'phone' => 'string|unique:clinics,phone,' . $clinic->id,
            'hospital_id' => 'exists:hospitals,id',
            'clinic_type' => 'in:general,specialized,multi-specialty',
            'specialization' => 'string',
            'address' => 'string',
            'city' => 'string',
            'state' => 'string',
            'pincode' => 'string',
            'timing_open' => 'nullable|date_format:H:i',
            'timing_close' => 'nullable|date_format:H:i',
            'capacity' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'notes' => 'nullable|string'
        ]);

        $clinic->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Clinic updated successfully',
            'data' => $clinic
        ]);
    }

    /**
     * Remove the specified clinic
     *
     * @param Clinic $clinic
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Clinic $clinic)
    {
        $clinic->delete();

        return response()->json([
            'success' => true,
            'message' => 'Clinic deleted successfully'
        ]);
    }
}
