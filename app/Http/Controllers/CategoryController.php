<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 
        $data = Category::withCount('designs')->get();
        return response()->view('cms.categories.index', ['categories' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // 
        return response()->view('cms.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //  
        $request->validate([ 
            'DesignName'=>'required|string|min:3 | max:15', 
            'Descrebtion'=>'required|string|min:10| max:150', 

        ],[
            'DesignName.required'=>'Enter Design Name name !'
        ]);
        // $category = new Category(); 
        // $category-> DesignName = $request->input('DesignName');
        // $category-> Descrebtion = $request->input('Descrebtion'); 
        // $isSaved = $category->save();  

         $isSaved = Category::create([
            'DesignName'=> $request->input('DesignName'), 
            'Descrebtion' => $request->input('Descrebtion')
        ]);
        return Redirect()->back()->with ('status', $isSaved) 
        ->with ([
            'status' => $isSaved,
            'message' => $isSaved ? "Category Saved successfully": 'Category Save Faild !'
        ]);
            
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
        // 
        return response()->view('cms.categories.edit', ['category' => $category ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        // 
        $request->validate([
    'DesignName' => 'required|string|min:3|max:15', 
    'Descrebtion' => 'required|string|min:10|max:150',
]);
        $category-> DesignName = $request->input('DesignName');
        $category-> Descrebtion = $request->input('Descrebtion'); 

        $saved = $category->save(); 
        // return redirect('/cms/admin/categories'); 
        return redirect()->route('categories.index')->with ([
            'status' => $saved,
            'message' => $saved ? "Category Saved successfully": 'Category Save Faild !'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // 
       $deleted = $category->delete();
    return redirect()->back()->with([
        'status' => $deleted,
        'message' => $deleted ? "Category deleted successfully" : "Category delete failed!"
    ]);
    }
}
