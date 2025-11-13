<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Project;

class AboutController extends Controller
{
    public function index()
    {
        $about = About::with(['experience','skill','project'])->first();

        // ambil 6 data terbaru dari tiap tabel
        $experiences = Experience::orderBy('id', 'desc')->take(6)->get();
        $skills = Skill::orderBy('id', 'desc')->take(6)->get();
        $projects = Project::orderBy('id', 'desc')->take(6)->get();

        return response()->json(compact('about', 'experiences', 'skills', 'projects'));
    }
}