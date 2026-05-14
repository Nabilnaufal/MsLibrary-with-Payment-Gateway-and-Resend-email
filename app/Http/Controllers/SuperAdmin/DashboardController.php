<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Total member
        $active_members = User::where('role', 'member')->where('status', 'active')->count();

        // total buku
        $total_books = Book::all()->count();

        // total Admin
        $total_admin = User::where('role', 'admin')->where('status', 'active')->count();

        // books by category

        $categories = Category::withCount('books')->get();

        $totalCategoryBooks = $categories->sum('books_count');

        $categoryData = $categories->map(function ($category) use ($totalCategoryBooks) {

            $percent = $totalCategoryBooks > 0
                ? round(($category->books_count / $totalCategoryBooks) * 100)
                : 0;

            return [
                'name' => $category->name,
                'count' => $category->books_count,
                'percent' => $percent,
            ];
        });

        $range = $request->range ?? 7;

        $labels = [];
        $stats = [];

        for ($i = $range - 1; $i >= 0; $i--) {

            $date = Carbon::now()->subDays($i);

            $labels[] = $date->format('d M');

            $stats[] = Borrowing::whereDate(
                'borrow_date',
                $date->toDateString()
            )->count();
        }

        // kirim data activity admin
        $activities = ActivityLog::latest()->take(5)->get();

        // admin dan superadmin
        $admins = User::whereIn('role', ['admin', 'superadmin'])->get();

        return view('superadmin.dashboard', compact(
            'active_members',
            'total_books',
            'total_admin',
            'categoryData',
            'labels',
            'stats',
            'range',
            'admins',
            'activities'
        ));
    }
}
