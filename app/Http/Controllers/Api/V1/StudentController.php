<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /** GET /api/v1/students?page=1&per_page=10&search=juan */
    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->input('per_page', 10), 50);
        $search = $request->input('search');

        $students = Student::query()
            ->when($search, fn ($q) => $q->where(fn ($inner) => $inner
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('course', 'like', "%{$search}%")
                ->orWhere('student_number', 'like', "%{$search}%")))
            ->latest()
            ->orderByDesc('id') // tiebreaker so pages never repeat or skip rows
            ->paginate($perPage);

        // total/last_page at the top level, which is where the Flutter code reads them
        return response()->json([
            'data' => StudentResource::collection($students->getCollection())->resolve(),
            'current_page' => $students->currentPage(),
            'last_page' => $students->lastPage(),
            'per_page' => $students->perPage(),
            'total' => $students->total(),
        ]);
    }

    /** POST /api/v1/students */
    public function store(StudentRequest $request): JsonResponse
    {
        $student = Student::create($request->validated());

        return response()->json(['data' => new StudentResource($student)], 201);
    }

    /** GET /api/v1/students/{student} */
    public function show(Student $student): JsonResponse
    {
        return response()->json(new StudentResource($student));
    }

    /** PUT /api/v1/students/{student} */
    public function update(StudentRequest $request, Student $student): JsonResponse
    {
        $student->update($request->validated());

        return response()->json(['data' => new StudentResource($student)]);
    }

    /** DELETE /api/v1/students/{student} */
    public function destroy(Student $student): JsonResponse
    {
        $student->delete();

        return response()->json(null, 204);
    }
}
