<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $page = request()->input('page', 1);
        $entries = request()->input('entries', 10);
        $search = request()->input('search');

        $categories = Category::when($search, function ($categories) {
            $categories = $categories->where('name', 'like', '%' . request()->search . '%');
        })->paginate($entries);

        return view('categories.index', compact('categories'))->with('i', ($page - 1) * $entries);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'status' => 'required|boolean',
        ]);

        try {
            $categories = new Category([
                'categoriID' => $request->categoriID,
                'name' => $request->name,
                'deskripsi' => $request->deskripsi,
                'kondisi' => $request->kondisi,
                'status' => $request->status,

            ]);
            $categories->save();

            return redirect()->route('categories.index')
                ->with('success', 'Category ' . $categories->name . 'has been added successfully!');
        } catch (\Throwable $th) {
            return back()->with('error', $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|boolean'
        ]);

        try {
            $category->update($request->only('name', 'status'));
            return redirect()->route('categories.index')
                ->with('success', 'Category ' . $category->name . ' has been updated successfully!');
        } catch (\Throwable $th) {
            return back()->with('error', $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        if ($category) {
            $category->delete();
            return redirect()->route('categories.index')
                ->with('success', 'Category ' . $category->name . ' has been deleted successfully!');
        } else {
            return back()->with('error', 'Category not found!');
        }
    }
}
