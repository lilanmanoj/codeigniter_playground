<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController{

    public function __construct(){
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = $this->userModel->getUsers();

        return view('layouts/header')
            .view('users/users', ['users' => $data])
            .view('layouts/footer');
    }

    public function create_user()
    {
        return view('layouts/header')
            .view('users/user_create')
            .view('layouts/footer');
    }

    public function store()
    {
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');

        if ($password !== $confirmPassword) {
            echo "<script>alert('Passwords do not match'); window.history.back();</script>";

            return;
        }

        $data = [
            'name_with_initials' => $this->request->getPost('name_with_initials'),
            'firstname' => $this->request->getPost('firstname'),
            'lastname' => $this->request->getPost('lastname'),
            'email' => $this->request->getPost('email'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ];

        $status = $this->userModel->addUser($data);

        if($status) {
            echo "<script>alert('User created successfully'); window.location='" . base_url('users') . "';</script>";
        } else {
            echo "<script>alert('User creation failed'); window.history.back();</script>";
        }
    }

    public function edit_user($user_id)
    {
        $user = $this->userModel->getUserByID($user_id);

        if (!$user) {
            echo "<script>alert('User not found'); window.history.back();</script>";

            return;
        }

        return view('layouts/header')
            .view('users/user_edit', ['user' => $user])
            .view('layouts/footer');
    }

    public function update($user_id)
    {
        $user = $this->userModel->getUserByID($user_id);

        if (!$user) {
            echo "<script>alert('User not found'); window.history.back();</script>";

            return;
        }

        $data = [
            'name_with_initials' => $this->request->getPost('name_with_initials'),
            'firstname' => $this->request->getPost('firstname'),
            'lastname' => $this->request->getPost('lastname'),
            'email' => $this->request->getPost('email')
        ];

        $status = $this->userModel->updateUser($user_id, $data);

        if($status) {
            echo "<script>alert('User updated successfully'); window.location='" . base_url('users') . "';</script>";
        } else {
            echo "<script>alert('User update failed'); window.history.back();</script>";
        }
    }

    public function delete_user($user_id)
    {
        $status = $this->userModel->deleteUser($user_id);

        if($status) {
            echo "<script>alert('User deleted successfully'); window.location='" . base_url('users') . "';</script>";
        } else {
            echo "<script>alert('User deletion failed'); window.history.back();</script>";
        }
    }

}