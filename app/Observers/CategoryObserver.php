<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class CategoryObserver
{
    public function created(Category $category)
    {
        ActivityLog::create([
            'action' => 'Added category',
            'description' => 'Menambakhkan Kategori '.$category->name,
            'user_name' => Auth::user()->name ?? 'System',
            'type' => 'category',
            'color' => 'purple',
        ]);
    }

    public function updated(Category $category)
    {
        ActivityLog::create([
            'action' => 'Updated category',
            'description' => 'Memperbaharui Kategori '.$category->name,
            'user_name' => Auth::user()->name ?? 'System',
            'type' => 'category',
            'color' => 'indigo',
        ]);
    }

    public function deleted(Category $category)
    {
        ActivityLog::create([
            'action' => 'Deleted category',
            'description' => 'Menghapus Kategori '.$category->name,
            'user_name' => Auth::user()->name ?? 'System',
            'type' => 'category',
            'color' => 'red',
        ]);
    }
}
