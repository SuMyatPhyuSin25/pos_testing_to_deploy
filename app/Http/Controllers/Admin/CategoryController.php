<?php

namespace App\Http\Controllers\admin;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController extends Controller
{
    //
    public function categoryList(){

       
      $categories = Category::orderBy('id', 'asc')
                      ->orderBy('created_at', 'desc')
                      ->paginate(3);
                           

        return view('admin.category.categoryList', compact('categories'));
    }

    public function createCategory(Request $request){

            $this->checkValidation($request);

            Category::create([
                'name'=>$request->categoryName
                
            ]);

            Alert::success('Success Title', 'Category created successfully! ');
            
                return redirect()->back()->with('success', 'Category created successfully!');



    }

    public function deleteCategory($id){

        Category::where('id', $id)->delete();

         Alert::success('Success Title', 'Category deleted successfully! ');


        return back();
    }

    public function editCategory($id){

        $category=Category::where('id', $id)->first();

        return view('admin.category.categoryEdit', compact('category'));
    }


    public function updateCategory($id, Request $request){

        $request['id'] = $id;

        $this->checkValidation($request);


        Category::where('id', $id)->update([

            'name'=>$request->categoryName
        ]);

             Alert::success('Success Title', 'Category updated successfully! ');


            return to_route('category#list');

      
            }

            
    private function checkValidation($request){

        $request->validate([

            'categoryName'=>'required|min:2|max:30|unique:categories,name,'.$request->id
        ],[
            'categoryName.required' => 'This field is required!'
        ]);

        
    }
}
