<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $today = Carbon::today();

        $query = User::query()
            ->where('role', 'member');

        // fiitur SEARCH
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%')
                    ->orWhere('memid', 'like', '%'.$request->search.'%');
            });
        }

        // STATUS FILTER
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // RELATIONS + COUNTS
        $members = $query
            ->withCount([
                'borrowings as borrowed_books_count' => function ($q) {
                    $q->where('status', 'borrowed');
                },
            ])
            ->latest()
            ->paginate(8)
            ->withQueryString();

        // STATS
        $total_members = User::where('role', 'member')->count();
        $active_borrowers = Borrowing::where('status', 'borrowed')
            ->distinct('user_id')
            ->count();

        $overdue_members = Borrowing::where('status', 'borrowed')
            ->whereDate('due_date', '<', $today)
            ->distinct('user_id')
            ->count();

        return view('admin.members.index', compact(
            'members',
            'total_members',
            'active_borrowers',
            'overdue_members'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $member)
    {
        User::where('id', $member->id)->delete();

        return redirect()->route('admin.members.index')
            ->with('success', 'Member berhasil Dihapus!');
    }

    public function suspend(User $member)
    {
        $member->update([
            'status' => 'suspended',
        ]);

        return back()->with(
            'success',
            'Member berhasil disuspend.'
        );
    }

    public function activate(User $member)
    {
        $member->update([
            'status' => 'active',
        ]);

        return back()->with(
            'success',
            'Member berhasil diaktifkan.'
        );
    }
}
