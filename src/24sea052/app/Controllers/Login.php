<?php

namespace App\Controllers;

use App\Models\LoginModel;

class Login extends BaseController{

    public function __construct()
    {

        $this->loginModel = new LoginModel();
        $this->session = session();

    }

    public function index()
    {

        if(isset($_POST['login']) && $_POST['login'] == 'login1234'){

            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->loginModel->userVerify($username);
            if(!empty($user)){
                if(password_verify($password, $user['password'])){
                    //echo "Username and Password matched";
                    $this->session->set([
                        'logged_in' => true,
                        'logged_user' => $user['user_id'],
                        'logged_firstname' => $user['firstname'],
                        'logged_lastname' => $user['lastname'],
                    ]);
                    return redirect()->to(base_url('dashboard'));
                }else{
                    echo "Username and Password not matched";
                }

            }else{
                echo "Username is not found";
            }

            //echo $_POST['username'];
            //echo $_POST['password'];

        }
        return view('login/login');

    }

    public function logout()
    {

        session()->destroy();
        return redirect()->to(base_url());

    }

}