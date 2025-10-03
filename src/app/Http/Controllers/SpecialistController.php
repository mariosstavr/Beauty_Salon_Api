<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Specialist;

class SpecialistController extends Controller
{
    public function index()
    {
        // Return all specialists as JSON
        return response()->json(Specialist::all());
    }
}
