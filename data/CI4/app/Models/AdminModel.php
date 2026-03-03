<?php

namespace App\Models;

use App\Entities\Admin;
use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table      = 'admins';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = Admin::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'username',
        'password',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'username' => 'required|min_length[3]|max_length[50]',
        'password' => 'required|min_length[8]|max_length[255]|regex_match[(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*\W)]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    // Methods

    public function findByUsername(string $username): object|null
    {
        return $this->where('username', $username)->first();
    }
}
