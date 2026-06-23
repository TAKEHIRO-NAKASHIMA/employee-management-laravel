<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\EmployeeService;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Http\Resources\EmployeeResource;

class EmployeeController extends Controller
{
    // 複数検索&ソート
    public function index(Request $request)
    {
        $employees = $this->employeeService->getEmployees($request->all());

        return EmployeeResource::collection($employees);
    }
    public function show(int $id): JsonResponse
    {
        $employee = $this->employeeService->findEmployeeById($id);

        return response()->json(new EmployeeResource($employee));
    }

    public function store(StoreEmployeeRequest $request): JsonResponse
    {
        $employee = $this->employeeService->createEmployee($request->validated());

        return response()->json(new EmployeeResource($employee), 201);
    }

    public function update(UpdateEmployeeRequest $request, int $id): JsonResponse
    {
        $employee = $this->employeeService->updateEmployee($id, $request->validated());

        return response()->json(new EmployeeResource($employee));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->employeeService->deleteEmployee($id);

        return response()->json([
            'message' => '社員を削除しました'
        ]);
    }


    public function __construct(
    private EmployeeService $employeeService
    ) {}

}