<?php

namespace App\Models;

/**
 * Department — the "one" side of a one-to-many relationship with users.
 */
class DepartmentModel extends BaseModel
{
    protected $table            = 'departments';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'code', 'description'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        // Needed so the `{id}` placeholder in the is_unique rules can resolve.
        'id'          => 'permit_empty|is_natural_no_zero',
        'name'        => 'required|string|min_length[2]|max_length[100]|is_unique[departments.name,id,{id}]',
        'code'        => 'permit_empty|alpha_numeric_punct|max_length[20]|is_unique[departments.code,id,{id}]',
        'description' => 'permit_empty|string',
    ];

    protected $validationMessages = [
        'name' => [
            'is_unique' => 'A department with this name already exists.',
        ],
    ];

    protected $skipValidation = false;

    /**
     * All users belonging to a department.
     *
     * @return array<int, array<string, mixed>>
     */
    public function users(int $departmentId, bool $onlyActive = false): array
    {
        $users = model(UserModel::class);

        if ($onlyActive) {
            $users->where('users.status', 'active');
        }

        return $users->byDepartment($departmentId);
    }

    /**
     * A single department together with its users under a `users` key.
     *
     * @return array<string, mixed>|null
     */
    public function withUsers(int $departmentId): ?array
    {
        $department = $this->find($departmentId);

        if ($department === null) {
            return null;
        }

        $department['users'] = $this->users($departmentId);

        return $department;
    }

    /**
     * Departments with a `user_count` column, for listing screens.
     *
     * @return array<int, array<string, mixed>>
     */
    public function withUserCount(): array
    {
        return $this->select('departments.*, COUNT(users.id) AS user_count')
            ->join('users', 'users.department_id = departments.id AND users.deleted_at IS NULL', 'left')
            ->groupBy('departments.id')
            ->orderBy('departments.name', 'ASC')
            ->findAll();
    }

    /**
     * Options list for a <select> field: [id => name].
     *
     * @return array<int, string>
     */
    public function dropdown(): array
    {
        return array_column($this->orderBy('name', 'ASC')->findAll(), 'name', 'id');
    }
}
