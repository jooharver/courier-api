<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Models\Courier;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CourierController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Courier::query();

        // 1. Search Logic (Budi Agung -> match Budiono Hadi Agung)
        $query->when($request->query('search'), function ($q, $search) {
            $terms = explode(' ', $search);
            foreach ($terms as $term) {
                $q->where('name', 'LIKE', "%{$term}%");
            }
        });

        // 2. Filter by Level (?level=2,3)
        $query->when($request->query('level'), function ($q, $level) {
            $levels = explode(',', $level);
            $q->whereIn('level', $levels);
        });

        // 3. Sorting (default: name asc, override: created_at desc)
        $sort = $request->query('sort', 'name');
        if ($sort === 'created_at') {
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        // 4. Pagination
        return response()->json($query->paginate(10));
    }

    public function store(StoreCourierRequest $request): JsonResponse
    {
        $courier = Courier::create($request->validated());
        return response()->json($courier, 201);
    }

    public function show(Courier $courier): JsonResponse
    {
        return response()->json($courier);
    }

    public function update(UpdateCourierRequest $request, Courier $courier): JsonResponse
    {
        $courier->update($request->validated());
        return response()->json($courier);
    }

    public function destroy(Courier $courier): JsonResponse
    {
        $courier->delete();
        return response()->json(['message' => 'Courier deleted successfully'], 200);
    }
}