<?php

namespace App\Http\Controllers\admin;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;


class ProductController extends Controller
{
    //

    public function addProduct(){

        $categories = Category::select( 'id','name')->get();

        return view('admin.product.productAdd', compact('categories'));
    }

    public function createProduct(Request $request){

        $this->checkValidation($request, "create");
        $data = $this->getData($request);

        
        if($request->hasFile('image')){

            $filename = uniqid() . $request->file('image')->getClientOriginalName();//get image name
            $request->file('image')->move(public_path() . "/productImage/" , $filename);
            $data['image'] = $filename;
        }

        Product::create($data);

         Alert::Success('success title', 'Product created successfully.');

        return to_route('product#list');


    }

    public function getData($request){

        return [
            
            'name'=>$request->name,
            'price'=>$request->price,
            'image'=>$request->image,
            'description'=>$request->description,
            'category_id'=>$request->categoryId,
          'stock'=>$request->stock,
            
        ];

    }

    //Show product List

    public function productList($action='default'){
    
        $products = Product::leftJoin('categories', 'products.category_id', '=', 'categories.id')
                            ->select('products.*', 'categories.name as category_name')
                            ->when($action=='lowAmt', function($query){
                                $query->where('products.stock', '<=', 3);
                            })
                          
                            ->when(request('searchKey'), function($query){
                                $query->whereAny(['products.name', 'categories.name'], 'like', '%' .request('searchKey'). '%' );
                            })
                            ->orderBy('products.created_at', 'desc')
                 
                            -> paginate(3);

                        

        return view('admin.product.productList', compact('products'));
    }

    //Product Detail

        public function detailProduct($id){
    
        $product = Product::leftJoin('categories', 'products.category_id', '=', 'categories.id')
                            ->select('products.*', 'categories.name as category_name')
                            ->where('products.id', $id)
                            ->orderBy('products.created_at', 'desc')
                            ->first();
                
        return view('admin.product.productDetail', compact('product'));

    }
   

    //Product Delete

    public function deleteProduct($id){

        Product::where('id', $id)->delete();

         Alert::Success('success title', 'Product deleted successfully.');

        return back();
    }

   

    public function editProduct($id){

        $category = Category::get();

        $product = Product::where('id', $id)->first();

        return view('admin.product.productEdit', compact('product', 'category'));
    }

    public function updateProduct(Request $request){

        $this->checkValidation($request, "update");
        $data = $this->getData($request);
        // dd($request->all());

        //update Image

        if($request->hasFile('image')){

            $oldImageName = $request->productImage;//get image name from input hidden

            if(file_exists(public_path("/productImage/" . $oldImageName))){

                unlink(public_path("/productImage/" . $oldImageName));
            }

            $fileName = uniqid() . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path() . "/productImage/" , $fileName);
            $data['image'] = $fileName;

        }else{

            $data['image'] = $request->productImage;
        }

    
        Product::where('id', $request->productId)->update($data);

          Alert::success('success title', 'Product updated successfully.');


        return to_route('product#list');
    }

    private function checkValidation($request, $action){

        $rules = [

           
            'name'=>'required|min:3|max:50|unique:products,name,'. $request->productId,
            'categoryId'=>'required|exists:categories,id',
            'price'=>'required|numeric|min:2',
            'description'=>'required|min:10',
            'stock'=>'required|numeric|max:999'
        ];

      $rules['image'] = $action=="create" ?  'required|file|mimes:png,jpg,jpeg,webp,svg,avif' : 'file|mimes:png,jpg,jpeg,webp,svg,avif';

        $messages = [
            'image.required'=>'This image field is required!',
            'name.required'=>'Product name is required!',
            'categoryId.required'=>'Category name is required!',
            'price.required'=>'Product price is required!',
            'description.required'=>'Description field is required!',
            'stock.required'=>'Stock field is required!',

        ];

        $request->validate($rules, $messages);



    }
}
