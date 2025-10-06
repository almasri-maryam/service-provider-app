<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleUserEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Services\Admin\CategoryService;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    /**
     * TODO: Display a listing of categories (Web Route)
     */
    public function index()
    {
        // TODO: Implement method to show categories list page
        $categories = $this->categoryService->getAllCategoriesList();
        return view("category.index", ['categories' => $categories]);
    }

    /**
     * TODO: Show the form for creating a new category (Web Route)
     */
    public function create()
    {
        // TODO: Implement method to show create category form
        $categories = $this->categoryService->getParentCategories();
        return view("category.create", ['categories' => $categories]);
    }

    /**
     * TODO: Store a newly created category (Web Route)
     */
    public function store(CategoryStoreRequest $request)
    {
        // TODO: Implement method to store new category
        $attr = $request->validated();
        $category = $this->categoryService->createCategory($attr);
        return redirect()->route('categories.index');
    }

    /**
     * TODO: Display the specified category (Web Route)
     */
    public function show($id)
    {
        // TODO: Implement method to show single category
        $category = $this->categoryService->getCategoryById($id);
        return view("category.show", ['category' => $category]);
    }

    /**
     * TODO: Show the form for editing the specified category (Web Route)
     */
    public function edit($id)
{
    $category = $this->categoryService->getCategoryById($id);
    $parentCategories = $this->categoryService->getParentCategories();

    return view("category.edit", [
        'category' => $category,
        'parentCategories' => $parentCategories
    ]);
}

    /**
     * TODO: Update the specified category (Web Route)
     */
    public function update(CategoryUpdateRequest $request, $id)
    {
        // TODO: Implement method to update category
        $attr = $request->validated();
        $category = $this->categoryService->updateCategory($id ,$attr);
        return redirect()->route('categories.index');
    }

    /**
     * TODO: Remove the specified category (Web Route)
     */
    public function destroy($id)
    {
        // TODO: Implement method to delete category
        $category = $this->categoryService->deleteCategory($id);
        return redirect()->route('categories.index');
    }
}

