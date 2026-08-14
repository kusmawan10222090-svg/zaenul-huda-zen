<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    public function index()
    {
        $set = DB::table('pengaturan')->where('id', 1)->first();

        return view('welcome', compact('set'));
    }
}
