<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginModel extends Model{

    public function userVerify($username){

        $builder = $this->db->table('users');
        $builder->select('user_id, firstname, lastname, password');
        $builder->where('username', $username);
        $query = $builder->get();
        return $query->getRowArray();

    }

}