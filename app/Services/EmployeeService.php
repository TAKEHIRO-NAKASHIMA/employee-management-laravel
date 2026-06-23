<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EmployeeService
{
    public function getEmployees(array $filters): LengthAwarePaginator
    {
        $query = Employee::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($query) use ($search) {
                $query->where(
                    'employee_code',
                    'ilike',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'name',
                    'ilike',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'email',
                    'ilike',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'position',
                    'ilike',
                    '%' . $search . '%'
                );
            });
        }

        $allowedSortColumns = [
            'id',
            'employee_code',
            'name',
            'email',
            'position',
        ];

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortOrder = $filters['sort_order'] ?? 'asc';

        if (!in_array($sortBy, $allowedSortColumns, true)) {
            $sortBy = 'id';
        }

        if (!in_array($sortOrder, ['asc', 'desc'], true)) {
            $sortOrder = 'asc';
        }

        $query->orderBy($sortBy, $sortOrder);

        return $query
            ->paginate(5)
            ->withQueryString();
    }
        public function createEmployee(array $data): Employee
    {
        return Employee::create($data);
    }

    public function findEmployeeById(int $id): Employee
    {
        return Employee::findOrFail($id);
    }

    public function updateEmployee(int $id, array $data): Employee
    {
        $employee = Employee::findOrFail($id);

        $employee->update($data);

        return $employee;
    }

    public function deleteEmployee(int $id): void
    {
        $employee = Employee::findOrFail($id);

        $employee->delete();
    }
}