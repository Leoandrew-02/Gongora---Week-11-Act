<?php

namespace App\Controllers;

class FormController extends BaseController
{
    public function index(): string
    {
        return view('form');
    }

    public function submit(): string
    {
        $user_input = $this->request->getPost('username');
        return view('form2', ['user_input' => $user_input]);
    }
}
