<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController{

    public function __construct(){

        $this->userModel = new UserModel();

    }

    public function index(){

        //if(session('logged_user') == true){

            $data['user'] = $this->userModel->getUserById(session()->get('logged_user'));
            return view('layouts/header').view('profile/profile',$data).view('layouts/footer');

        /*}else{

            return redirect()->to(base_url());

        }*/

    }

}