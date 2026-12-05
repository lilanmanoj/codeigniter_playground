<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model{

    public function getUsers(){
        $builder = $this->db->table('users')
                ->select('
                    user_id,
                    name_with_initials,
                    firstname,
                    lastname,
                    email,
                    username
                ')
                ->orderBy('user_id', 'ASC');

        return $builder->get()->getResult();
    }

    public function getUserByID($id){
        $builder = $this->db->table('users')
                ->select('
                    user_id,
                    name_with_initials,
                    firstname,
                    lastname,
                    email,
                    username
                ')
                ->where('user_id', $id);

        return $builder->get()->getRow();
    }

    public function addUser($data){
        $builder = $this->db->table('users');

        return $builder->insert($data);
    }

    public function updateUser($id, $data){
        $builder = $this->db->table('users')
            ->where('user_id', $id);

        return $builder->update($data);
    }

    public function deleteUser($id){
        $builder = $this->db->table('users')
            ->where('user_id', $id);

        return $builder->delete();
    }

}