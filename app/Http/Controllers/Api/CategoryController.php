<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    // GET: Melihat semua kategori
    public function index()
    {
        $categories = $this->categoryService->getAllCategories();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    // GET: Melihat detail kategori
    public function show(int $id)
    {
        $category = $this->categoryService->getCategoryById($id);

        return response()->json([
            'success' => true,
            'data' => $category,
        ]);
    }

    // POST: Menambahkan kategori
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        $category = $this->categoryService->createCategory($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully.',
            'data' => $category,
        ], 201);
    }

    // PUT/PATCH: Mengubah kategori
    public function update(Request $request, int $id)
    {
        $category = $this->categoryService->getCategoryById($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string',
        ]);

        $this->categoryService->updateCategory($category, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully.',
            'data' => $category->fresh(),
        ]);
    }

    // DELETE: Menghapus kategori
    public function destroy(int $id)
    {
        $category = $this->categoryService->getCategoryById($id);

        if ($category->achievements()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Category cannot be deleted because it is used by achievements.',
            ], 409);
        }

        $this->categoryService->deleteCategory($category);

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully.',
        ]);
    }
}
