<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recipient;

class RecipientController extends Controller
{
    public function index()
    {
        return response()->json(Recipient::all());
    }
}

