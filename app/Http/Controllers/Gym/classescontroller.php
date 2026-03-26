<?php

namespace App\Http\Controllers\gym;

use App\Http\Controllers\Controller;

class classescontroller extends Controller
{
    public function index()
    {
        return view('gym.classes.index');
    }
    public function create()
    {
        return view('gym.classes.create');
    }
    public function edit($id)
    {
        return view('gym.classes.edit', compact('id'));
    }
}
