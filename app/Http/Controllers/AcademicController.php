<?php
namespace App\Http\Controllers;
use App\Models\AcademicScore;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    public function index()
    {
        $scores = AcademicScore::with('student')->paginate(20);
        return view('admin.academics.index', compact('scores'));
    }
}
