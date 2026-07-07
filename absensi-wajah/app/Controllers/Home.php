<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Fungsi ini HANYA KHUSUS untuk membuka tampilan scan wajah.
        
        return view('scan');
    }
}