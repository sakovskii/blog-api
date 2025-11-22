<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Routing\Controller;


class UserController extends Controller
{
    public function index()
    {
        return User::all('id', 'name', 'email');
    }

}
