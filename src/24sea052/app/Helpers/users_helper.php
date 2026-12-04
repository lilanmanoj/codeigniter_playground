<?php

use App\Models\UserModel;

function getUserName($userID){

    $userModel = new UserModel();
    $userDetails = $userModel->getUserByID($userID);
    return $userDetails['firstname']." ".$userDetails['lastname'];


}