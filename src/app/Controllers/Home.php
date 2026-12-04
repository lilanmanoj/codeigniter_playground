<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function test(): string
    {
        return view('test');
    }

    public function welcome(string $name)
    {
        echo ("<h2>Hi " . $name . ", Welcome to my website!</h2>");
    }

    public function intro(string $name, int $age)
    {
        echo ("<h2>I'm " . $name . ", I am " . $age . " years old.</h2>");
    }

    public function about(): string
    {
        return view('about');
    }
}
