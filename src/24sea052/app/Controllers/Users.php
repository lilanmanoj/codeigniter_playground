<?php

namespace App\Controllers;

class Users extends BaseController{

    public function __construct(){

    }

    public function index(){

        return view('layouts/header').view('users/users').view('layouts/footer');

    }

    public function create_user(){

            //You may use the following to alert
            /*if($status){
                echo "<script>alert('User created successfully');</script>";
            }else{
                echo "<script>alert('User creation failed');</script>";
            }*/

    }

    public function edit_user($user_id){

    }

    public function delete_user($user_id){

    }

}