<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Store a new category within the group.
     */
    public function store(Request $request, Group $group): RedirectResponse
    {
        $this->authorize('manageCategories', $group);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->where('group_id', $group->id),
            ],
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $group->categories()->create($validated);

        return back()->with('success', "Kategori \"{$validated['name']}\" berhasil dibuat.");
    }

    /**
     * Update an existing category belonging to the group.
     */
    public function update(Request $request, Group $group, Category $category): RedirectResponse
    {
        $this->authorize('manageCategories', $group);
        abort_unless($category->group_id === $group->id, 404);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->where('group_id', $group->id)
                    ->ignore($category->id),
            ],
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $category->update($validated);

        return back()->with('success', "Kategori \"{$category->name}\" berhasil diperbarui.");
    }

    /**
     * Delete a category from the group.
     */
    public function destroy(Group $group, Category $category): RedirectResponse
    {
        $this->authorize('manageCategories', $group);
        abort_unless($category->group_id === $group->id, 404);

        $name = $category->name;
        $category->delete();

        return back()->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }
}
