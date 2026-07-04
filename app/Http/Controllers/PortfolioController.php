<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Review;
use App\Models\SocialLink;
use App\Models\Tool;
use Inertia\Inertia;

class PortfolioController extends Controller
{
    public function index()
    {
        return Inertia::render('Home', [
            'projects' => Project::with('tools')
                ->orderByDesc('featured')
                ->orderByDesc('start_date')
                ->get(),

            'tools' => Tool::all(),

            'reviews' => Review::latest()->get(),

            'socialLinks' => SocialLink::all(),
        ]);
    }
}
