<?php

namespace Modules\Genarel\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Reminder\Models\ReminderCategory;
use Modules\Dashboard\Http\Middleware\SuperAdminMiddleware;

class ReminderCategoryController extends Controller
{
    /**
     * Show the form for creating a new reminder category.
     */
    public function create()
    {
        return view('genarel::reminder-categories.create');
    }

    /**
     * Store a newly created reminder category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:reminder_categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        ReminderCategory::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('genarel.reminder-categories.index')
            ->with('success', 'Reminder category created successfully!');
    }

    /**
     * Display a listing of reminder categories.
     */
    public function index()
    {
        $categories = ReminderCategory::withCount('users')->latest()->paginate(15);
        return view('genarel::reminder-categories.index', compact('categories'));
    }

    /**
     * Show the form for editing the specified reminder category.
     */
    public function edit($id)
    {
        $category = ReminderCategory::findOrFail($id);
        return view('genarel::reminder-categories.edit', compact('category'));
    }

    /**
     * Update the specified reminder category.
     */
    public function update(Request $request, $id)
    {
        $category = ReminderCategory::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:reminder_categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('genarel.reminder-categories.index')
            ->with('success', 'Reminder category updated successfully!');
    }

    /**
     * Remove the specified reminder category.
     */
    public function destroy($id)
    {
        $category = ReminderCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('genarel.reminder-categories.index')
            ->with('success', 'Reminder category deleted successfully!');
    }
}

