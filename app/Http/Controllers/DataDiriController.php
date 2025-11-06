<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataDiriController extends Controller
{
    public function index()
    {
        $dataDiri = [
            'nama_lengkap'  => 'Avesena Giblaltar Filasufa Kay',
            'nama_panggilan'=> 'Ve',
            'ttl'           => 'Bumi, 90/200/9999',
            'alamat'        => 'Bumi, Asia, Indonesia, Jawa, Banjarnegara',
            'telepon'       => '0123456789',
            'pendidikan'    => 'Kuiah'
        ];

        return view('datadiri', compact('dataDiri'));
    }
}

