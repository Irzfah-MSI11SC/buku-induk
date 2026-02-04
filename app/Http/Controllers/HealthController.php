<?php
namespace App\Http\Controllers;
use App\Models\HealthRecord;
use Illuminate\Http\Request;

class HealthController extends Controller
{
    public function index()
    {
        $records = HealthRecord::with('student')->paginate(20);
        return view('admin.health.index', compact('records'));
    }
}
