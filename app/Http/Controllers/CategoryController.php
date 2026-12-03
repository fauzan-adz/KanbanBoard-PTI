<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    /**
     * Store a new category within the group.
     */
    public function store(StoreCategoryRequest $request, Group $group): RedirectResponse
    {
        $validated = $request->validated();

        $group->categories()->create($validated);

        return back()->with('success', "Kategori \"{$validated['name']}\" berhasil dibuat.");
    }

    /**
     * Update an existing category belonging to the group.
     */
    public function update(UpdateCategoryRequest $request, Group $group, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return back()->with('success', "Kategori \"{$category->name}\" berhasil diperbarui.");
    }

    /**
     * Delete a category from the group.
     */
    public function destroy(Group $group, Category $category): RedirectResponse
    {
        $this->authorize('manageCategories', $group);

        $name = $category->name;
        $category->delete();

        return back()->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }
}
