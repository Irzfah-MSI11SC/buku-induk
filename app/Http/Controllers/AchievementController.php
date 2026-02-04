<?php
namespace App\Http\Controllers;
use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::with('student')->paginate(20);
        return view('admin.achievements.index', compact('achievements'));
    }
}
