<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class temanController extends Controller
{
    public function index(){
        $dt= [
            [
                'idbuku'=>1,
                'namateman'=>'ratatui',
                'alamat'=>'Jl. Lurus Trus Blok D.29A',
                'kota'=>'Tabanan',
                'telp'=>'36376893',
                'wa'=>'75427882',

            ],
            [
                'idbuku'=>2,
                'namateman'=>'veve',
                'alamat'=>'Jl. belakang Trus Blok D.29A',
                'kota'=>'Singaraja',
                'telp'=>'24678578',
                'wa'=>'72854725',
            ],
        ];
        return view('teman',compact('dt') );
    }
}
