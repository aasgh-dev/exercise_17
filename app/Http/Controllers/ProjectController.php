<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function data_print($param1, $param2)
    {
        return "البيانات المستلمة هي: " . $param1 . " و " . $param2;
    }
}
