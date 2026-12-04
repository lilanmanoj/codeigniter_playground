<?php

namespace App\Controllers;

class Dashboard extends BaseController{

    public function __construct()
    {

        helper(['url','form']);

    }

    public function index(){

        //if(session('logged_user') == true){

            return view('layouts/header').view('dashboard/dashboard').view('layouts/footer');

        /*}else{

            return redirect()->to(base_url());

        }*/

    }

}