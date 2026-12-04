<?php

namespace App\Controllers;

class Bank extends BaseController
{
    public function index()
    {

    }

    public function details(): string
    {
        $data = [
            "bank_name" => "Hatton National Bank",
            "account_name" => "R. P. L. Manoj",
            "account_number" => "1123131110992"
        ];

        return view('bank/bank_details', $data);
    }
}
