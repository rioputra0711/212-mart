<?php 

namespace App\Http\Controllers; 

use App\Models\Category; 
use Illuminate\Http\Request; 

class CategoryController extends Controller 
{ 
    public function index() 
    { 
        $categories = Category::all(); 
        return view('pages.category.index', compact('categories')); 
    } 

    public function store(Request $request) 
    { 
        $request->validate([ 
            'category_code' => 'required|numeric|digits:2|unique:categories,category_code',
            'category_name' => 'required|string|max:255', 
        ]); 

        Category::create([ 
            'category_code' => $request->category_code,
            'category_name' => $request->category_name 
        ]); 

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!'); 
    } 

    public function edit($id)
    {
        // $id di sini sekarang berisi category_code
        $category = Category::findOrFail($id);
        return view('pages.category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'category_name' => $request->category_name
        ]);

        return redirect()->route('category.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy($id) 
    { 
        Category::findOrFail($id)->delete(); 
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!'); 
    } 
}