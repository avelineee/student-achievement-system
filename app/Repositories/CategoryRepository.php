<?php

namespace App\Repositories;

use App\Models\Category;

class CategoryRepository
{
    // Mengambil semua kategori
    public function getAll()
    {
        return Category::withCount('achievements')->get();
    }

    // Mengambil detail kategori
    public function findById(int $id)
    {
        return Category::with('achievements')->findOrFail($id);
    }

    // Menambahkan kategori
    public function create(array $data)
    {
        return Category::create($data);
    }

    // Mengubah kategori
    public function update(Category $category, array $data)
    {
        $category->update($data);

        return $category;
    }

    // Menghapus kategori
    public function delete(Category $category)
    {
        return $category->delete();
    }
}