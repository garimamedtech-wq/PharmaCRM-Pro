<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    /**
     * Display a listing of hospitals
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $query = Hospital::query();

        // Filter by city
        if ($request->has('city')) {
            $query->byCity($request->city);
        }

        // Filter by hospital type
        if ($request->has('type')) {
            $query->byType($request->type);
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

        $hospitals = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $hospitals->items(),
            'pagination' => [
                'total' => $hospitals->total(),
                'per_page' => $hospitals->perPage(),
                'current_page' => $hospitals->currentPage(),
                'last_page' => $hospitals->lastPage()
            ]
        ]);
    }

    /**
     * Store a newly created hospital
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:hospitals',
            'email' => 'nullable|email|unique:hospitals',
            'phone' => 'required|string|unique:hospitals',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'pincode' => 'required|string',
            'country' => 'nullable|string',
            'website' => 'nullable|url',
            'hospital_type' => 'required|in:government,private,ngo',
            'beds' => 'nullable|integer|min:1',
            'accreditation' => 'nullable|string',
            'is_active' => 'boolean',
            'notes' => 'nullable|string'
        ]);

        $hospital = Hospital::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Hospital created successfully',
            'data' => $hospital
        ], 201);
    }

    /**
     * Display the specified hospital
     *
     * @param Hospital $hospital
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Hospital $hospital)
    {
        $hospital->load(['doctors', 'clinics', 'patients']);

        return response()->json([
            'success' => true,
            'data' => $hospital
        ]);
    }

    /**
     * Update the specified hospital
     *
     * @param Request $request
     * @param Hospital $hospital
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Hospital $hospital)
    {
        $validated = $request->validate([
            'name' => 'string|max:255|unique:hospitals,name,' . $hospital->id,
            'email' => 'nullable|email|unique:hospitals,email,' . $hospital->id,
            'phone' => 'string|unique:hospitals,phone,' . $hospital->id,
            'address' => 'string',
            'city' => 'string',
            'state' => 'string',
            'pincode' => 'string',
            'country' => 'nullable|string',
            'website' => 'nullable|url',
            'hospital_type' => 'in:government,private,ngo',
            'beds' => 'nullable|integer|min:1',
            'accreditation' => 'nullable|string',
            'is_active' => 'boolean',
            'notes' => 'nullable|string'
        ]);

        $hospital->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Hospital updated successfully',
            'data' => $hospital
        ]);
    }

    /**
     * Remove the specified hospital
     *
     * @param Hospital $hospital
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Hospital $hospital)
    {
        $hospital->delete();

        return response()->json([
            'success' => true,
            'message' => 'Hospital deleted successfully'
        ]);
    }
}
