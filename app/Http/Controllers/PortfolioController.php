<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        try {
            $projects = Project::query()
                ->where('is_published', true)
                ->orderByDesc('sort_order')
                ->orderByDesc('created_at')
                ->get();
        } catch (QueryException) {
            $projects = new Collection();
        }

        return view('portfolio.index', compact('projects'));
    }
}
