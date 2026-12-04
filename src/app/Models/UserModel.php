<?php

namespace App\Models;

/**
 * User — the "many" side of a one-to-many relationship with departments.
 */
class UserModel extends BaseModel
{
    protected $table          = 'users';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $protectFields  = true;
    protected $allowedFields  = [
        'department_id',
        'first_name',
        'last_name',
        'email',
        'password_hash',
        'status',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        // Needed so the `{id}` placeholder in the is_unique rule can resolve.
        'id'            => 'permit_empty|is_natural_no_zero',
        'department_id' => 'permit_empty|is_natural_no_zero|is_not_unique[departments.id]',
        'first_name'    => 'required|string|min_length[2]|max_length[60]',
        'last_name'     => 'required|string|min_length[2]|max_length[60]',
        'email'         => 'required|valid_email|max_length[190]|is_unique[users.email,id,{id}]',
        'password_hash' => 'required|string',
        'status'        => 'permit_empty|in_list[active,inactive]',
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'This email address is already registered.',
        ],
        'department_id' => [
            'is_not_unique' => 'The selected department does not exist.',
        ],
    ];

    protected $skipValidation = false;

    /**
     * The department a user belongs to, or null when unassigned.
     *
     * @return array<string, mixed>|null
     */
    public function department(int $userId): ?array
    {
        $user = $this->find($userId);

        if ($user === null || $user['department_id'] === null) {
            return null;
        }

        return model(DepartmentModel::class)->find((int) $user['department_id']);
    }

    /**
     * All users of one department.
     *
     * @return array<int, array<string, mixed>>
     */
    public function byDepartment(int $departmentId): array
    {
        return $this->where('users.department_id', $departmentId)
            ->orderBy('users.first_name', 'ASC')
            ->findAll();
    }

    /**
     * Users joined to their department, exposing `department_name`
     * and `department_code` alongside the user columns.
     *
     * Chainable, so callers can add their own conditions:
     *   $users->withDepartment()->where('users.status', 'active')->findAll();
     */
    public function withDepartment(): self
    {
        $this->select('users.*, departments.name AS department_name, departments.code AS department_code')
            ->join('departments', 'departments.id = users.department_id', 'left');

        return $this;
    }

    /**
     * A single user together with their department under a `department` key.
     *
     * @return array<string, mixed>|null
     */
    public function withDepartmentRelation(int $userId): ?array
    {
        $user = $this->find($userId);

        if ($user === null) {
            return null;
        }

        $user['department'] = $user['department_id'] === null
            ? null
            : model(DepartmentModel::class)->find((int) $user['department_id']);

        return $user;
    }

    /**
     * Create a user from a plain-text password.
     *
     * @param array<string, mixed> $data Uses `password`, not `password_hash`.
     *
     * @return int|false The new user ID, or false when validation fails.
     */
    public function createUser(array $data): int|false
    {
        if (isset($data['password'])) {
            $data['password_hash'] = password_hash((string) $data['password'], PASSWORD_DEFAULT);
            unset($data['password']);
        }

        $id = $this->insert($data);

        return $id === false ? false : (int) $id;
    }

    /**
     * Replace a user's password with a new plain-text one.
     */
    public function changePassword(int $userId, string $plainPassword): bool
    {
        return $this->update($userId, [
            'password_hash' => password_hash($plainPassword, PASSWORD_DEFAULT),
        ]);
    }

    /**
     * Verify a login and return the matching user, or null.
     *
     * @return array<string, mixed>|null
     */
    public function verifyCredentials(string $email, string $plainPassword): ?array
    {
        $user = $this->where('email', $email)
            ->where('status', 'active')
            ->first();

        if ($user === null || ! password_verify($plainPassword, $user['password_hash'])) {
            return null;
        }

        return $user;
    }

    /**
     * Move a user to another department, or detach them with null.
     */
    public function assignToDepartment(int $userId, ?int $departmentId): bool
    {
        return $this->update($userId, ['department_id' => $departmentId]);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }
}
