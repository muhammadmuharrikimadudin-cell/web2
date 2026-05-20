<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\View\View;

class SkillController extends Controller
{
    /**
     * Show list of skills.
     */
    public function index(): View
    {
        $skills = Skill::orderByDesc('level')->get();
        return view('skills.index', compact('skills'));
    }
}
