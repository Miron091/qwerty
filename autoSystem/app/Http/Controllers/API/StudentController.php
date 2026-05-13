<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Student;
//use Illuminate\Http\Request;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class StudentController extends Controller
{
    use AuthorizesRequests;

    /**
     * @throws AuthorizationException
     */
    public function index()
    {
        $this->authorize('viewAny',Student::class);
        $students = Student::paginate(15);
        //class students отвечает за взаимодействие с таблицой Students
        return StudentResource::collection($students);
    }

    public function store(StoreStudentRequest $request)
    {
        $this->authorize('create', Student::class);
        // validated() возвращает только те поля, что описаны в Request-классе
        $validatedData = $request->validated();
        var_dump($validatedData);
        //$student = new Student();
        //$student->name = $request->name;
        //$student->save();
        $student = Student::create($validatedData);

        return response()->json([
            'status'  => 'success',
            'message' => 'Студент успешно зачислен',
            'data'    => new StudentResource($student)
        ], 201);
    }

    public function show(Student $student): StudentResource
    {
        $this->authorize('view', $student);
        return new StudentResource($student);
    }

    public function update(UpdateStudentRequest $request, Student $student): JsonResponse
    {
        $this->authorize('update',$student);
        // Обновляем модель только прошедшими валидацию данными
        $student->update($request->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Профиль студента обновлен',
            'data'    => new StudentResource($student)
        ]);
    }

    public function destroy(Student $student): JsonResponse
    {
        $this->authorize('delete',$student);
        $student->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Студент успешно удален из системы'
        ], 200);
    }
}
