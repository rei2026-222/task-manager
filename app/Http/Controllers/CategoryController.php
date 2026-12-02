<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('tasks')->orderBy('id', 'desc')->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'カテゴリーを追加しました。');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'カテゴリーを更新しました。');
    }

    public function destroy(Category $category)
   {
    if ($category->tasks()->exists()) {
        return redirect()
            ->route('categories.index')
            ->with('error', 'タスクが紐づいているカテゴリーは削除できません。');
    }

    $category->delete();

    return redirect()
        ->route('categories.index')
        ->with('success', 'カテゴリーを削除しました。');
    }
    public function show(Category $category)
    {
    return view('categories.show', compact('category'));
    }
    
    }