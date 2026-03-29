<?php

namespace App\Http\Controllers;

use App\Modules\CourseScraper\Actions\FetchCoursesAction;
use App\Modules\CourseScraper\Models\YouTubeCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class YouTubeScraperController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');
        
        $query = YouTubeCourse::query();
        if ($category && $category !== 'All') {
            $query->where('category', $category);
        }
        
        $courses = $query->latest()->paginate(12)->withQueryString();

        // Get counts for each category for the UI tabs
        $categoriesWithCounts = YouTubeCourse::select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->get();

        $totalCount = YouTubeCourse::count();

        return view('scraper.index', compact('courses', 'categoriesWithCounts', 'totalCount'));
    }

    public function fetch(Request $request, FetchCoursesAction $fetchAction)
    {
        $request->validate(['categories' => 'required|string']);

        $stats = $fetchAction->execute($request->input('categories'));

        return response()->json([
            'success' => true,
            'message' => "تمت المعالجة بنجاح. تم حفظ {$stats['new_courses_saved']} دورة جديدة.",
            'stats' => $stats
        ]);
    }
}
