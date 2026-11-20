<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Bang Windut';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}
