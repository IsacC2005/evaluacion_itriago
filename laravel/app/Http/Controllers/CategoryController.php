<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index', [
            'categories' => Category::withCount('vehicles')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('categories.form', ['category' => new Category()]);
    }

    public function store(Request $request)
    {
        Category::create($this->validateData($request));
        return redirect()->route('categories.index')->with('success', 'Categoría creada.');
    }

    public function edit(Category $category)
    {
        return view('categories.form', ['category' => $category]);
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validateData($request, $category->id));
        return redirect()->route('categories.index')->with('success', 'Categoría actualizada.');
    }

    public function destroy(Category $category)
    {
        if ($category->vehicles()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'No se puede eliminar: tiene vehículos asociados.');
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Categoría eliminada.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        $nameRule = 'required|string|max:120|unique:categories,name';
        if ($ignoreId) {
            $nameRule .= ',' . $ignoreId;
        }

        return $request->validate([
            'name' => $nameRule,
            'description' => 'nullable|string',
        ]);
    }
}
