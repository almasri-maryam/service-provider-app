<?php

namespace App\Http\Services\Admin;

use App\Exceptions\GeneralException;
use App\Models\Category;
use Exception;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    public function getAllCategoriesList(): Collection
    {
        // TODO: Implement method to get all categories with parent relationship
        return Category::with('parent')->get();
          
    }

    public function getCategoryById(int $id): Category
    {
        // TODO: Implement method to get category by ID with relationships

        /**$category = Category::with(['parent' , 'children'])->findOrFail($id);
        *return $category;
    */
        $category = Category::with(['parent', 'children'])->find($id);

        if (! $category) {
            throw new GeneralException("Category with ID {$id} not found", 404);
        }
        return $category;
    }


    public function createCategory(array $data): Category
    {
        // TODO: Implement method to create a new category
        
        $category = Category::create([
            "name" =>$data["name"],
            "parent_id" => $data["parent_id"] ?? null ,
        ]);
        return $category ;
    }

    public function updateCategory(int $id, array $data): Category
    {
        // TODO: Implement method to update category

        $category = Category::find($id);

        try{
            $category ->update([
                "name" => $data["name"],
                "parent_id" => $data["parent_id"] ?? null ,
            ]);

        } catch (\Exception $e) {
            throw new GeneralException("Failed to update category: " . $e->getMessage(), 500);
        }
        return $category;
    }

  
    public function deleteCategory(int $id): bool
    {
            // TODO: Implement method to delete category

        $category = Category::find($id);

        if ($category) {
            return $category->delete(); 
        }
        return false;
     }

    public function getParentCategories(): Collection
    {
        // TODO: Implement method to get parent categories
        return Category::whereNull("parent_id")->get();
    }

    public function hasChildren(int $id): bool
    {
        // TODO: Implement method to check if category has children
        return Category::where('parent_id', $id)->exists();
    }

    public function getCategoriesForApi(array $params = [])
    {
         $categories = Category::query();
        
        if(isset($params["parent_id"])){
            $categories = $categories->parentId($params["parent_id"]);
        }

        return collect(); // Temporary return
        if(isset($params["search"])){
            $categories = $categories->where("name", "like", "%{$params["search"]}%");

    
       if(isset($params["order_by"])){
            $categories = $categories->orderBy($params["order_by"], $params["order_direction"]);
        }

        return $categories->paginate(10);
    }

}
}
    
