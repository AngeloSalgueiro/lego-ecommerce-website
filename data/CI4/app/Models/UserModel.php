<?php

namespace App\Models;

use App\Entities\User;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType = User::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone_number',
        'address',
        'zip_code',
        'city',
        'country',
        'card_number',
        'card_expiry_month',
        'card_expiry_year',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'first_name' => 'required|min_length[3]|max_length[50]',
        'last_name' => 'required|min_length[3]|max_length[50]',
        'email' => 'required|valid_email',
        'password' => 'required|min_length[8]|max_length[255]|regex_match[(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*\W)]',
        'phone_number' => 'permit_empty|max_length[20]',
        'address' => 'permit_empty|max_length[255]',
        'zip_code' => 'permit_empty|max_length[10]',
        'city' => 'permit_empty|max_length[100]',
        'country' => 'permit_empty|max_length[100]',
        'card_number' => 'permit_empty|exact_length[16]',
        'card_expiry_month' => 'permit_empty|integer',
        'card_expiry_year' => 'permit_empty|integer',
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];
}
