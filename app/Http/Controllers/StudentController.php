<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return "Halaman Student";
    }

    public function show($name)
    {
        return"Nama Siswa : " . $name;
    }
}
