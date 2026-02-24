<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;


class ProductController extends Controller
{
    public function list(){
        $allData = Product::orderBy('id','desc')->paginate(10);
        return view('layouts.backend.product.product_list',compact('allData'));
    }

    public function add(){
        $categories = Category::all();
        $brands = Brand::all();
        $suppliers = Supplier::all();
        $warehouses = Warehouse::all();
        return view('layouts.backend.product.add_product',compact('categories','brands','warehouses','suppliers'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'code'      => 'required|string|max:255|unique:products,code',
            'category_id'  => 'required|exists:categories,id',
            'brand_id'  => 'required|exists:brands,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'supplier_id'  => 'required|exists:suppliers,id',
            'price'     => 'required',
            'product_qty' => 'required|integer|min:1',
            'stock_alert' => 'required|integer|min:0|max:' . $request->product_qty,
            'status'    => 'required|in:Received,Pending,Ordered',
            'image.*'   => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
    
        // Store product in the database
        $product = Product::create([
            'name' => $request->name,
            'code' => $request->code,
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'warehouse_id' => $request->warehouse_id,
            'supplier_id' => $request->supplier_id,
            'price' => $request->price,
            'stock_alert' => $request->stock_alert,
            'note' => $request->note,
            'product_qty' => $request->product_qty,
            'status' => $request->status,
            'created_at' => now(),
        ]);
    
        $product_id = $product->id;
    
        // Multiple Image Upload
        if ($request->hasFile('image')) {
            $manager = new ImageManager(new Driver());
            
            foreach ($request->file('image') as $img) {
                $imageName = hexdec(uniqid()).'.'.$img->getClientOriginalExtension();
                $imagePath = 'upload/productimg/'.$imageName;
                
                // Process image
                $image = $manager->read($img)
                    ->resize(150, 150)
                    ->encode();
                
                Storage::disk('public')->put($imagePath, $image);
                
                ProductImage::create([
                    'product_id' => $product_id,
                    'image' => $imagePath
                ]);
            }
        }
    
        $notification = array(
            'message'    => 'Product created successfully.',
            'alert-type' => 'success'
        );
        return redirect()->route('list_product')->with($notification);
    }


    public function ProductDetails($id) {
        $product = Product::with('images', 'brand')->findOrFail($id);
        return view('layouts.backend.product.details_product', compact('product'));
    }
    
    public function edit($id){
        $editData = Product::find($id);
        $brands = Brand::all();
        $categories = Category::all();
        $warehouses = Warehouse::all();
        $suppliers = Supplier::all();
        $multiimg = ProductImage::where('product_id',$id)->get();
        return view('layouts.backend.product.edit_product',
        compact('editData','brands','categories','multiimg','warehouses','suppliers'));
     }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'           => 'required|string',
            'code'           => 'required|string|unique:products,code,'.$id,
            'category_id'    => 'required|integer|exists:categories,id',
            'brand_id'       => 'required|integer|exists:brands,id',
            'price'          => 'nullable|numeric',
            'stock_alert'    => 'required|integer|min:0',
            'note'           => 'nullable|string',
            'warehouse_id'   => 'required|integer|exists:warehouses,id',
            'supplier_id'    => 'required|integer|exists:suppliers,id',
            'product_qty'    => 'required|integer|min:1',
            'status'         => 'required|string|in:Received,Pending,Ordered',
            'image.*'        => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'remove_images'  => 'nullable|array',
        ]);

        $product = Product::findOrFail($id);

        $product->update([
            'name'         => $request->name,
            'code'         => $request->code,
            'category_id'  => $request->category_id,
            'brand_id'     => $request->brand_id,
            'price'        => $request->price,
            'stock_alert'  => $request->stock_alert,
            'note'         => $request->note,
            'warehouse_id' => $request->warehouse_id,
            'supplier_id'  => $request->supplier_id,
            'product_qty'  => $request->product_qty,
            'status'       => $request->status,
        ]);

        // Initialize ImageManager
        $manager = new ImageManager(new Driver());

        // Handle new image uploads (if any)
        if ($request->hasFile('image')) {
            // Ensure directory exists
            Storage::disk('public')->makeDirectory('upload/productimg/');

            foreach ($request->file('image') as $image) {
                try {
                    $imageName = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                    $imagePath = 'upload/productimg/'.$imageName;

                    // Process and store image
                    $processedImage = $manager->read($image)
                        ->resize(150, 150)
                        ->encode();

                    Storage::disk('public')->put($imagePath, $processedImage);

                    // Save the image record
                    $product->images()->create([
                        'image' => $imagePath
                    ]);

                } catch (\Exception $e) {
                    Log::error('Image upload failed: '.$e->getMessage());
                    continue;
                }
            }
        }

        // Handle removal of images
        if ($request->has('remove_images')) {
            foreach ($request->remove_images as $imageId) {
                $image = ProductImage::find($imageId);
                
                if ($image && $image->product_id == $product->id) {
                    if (Storage::disk('public')->exists($image->image)) {
                        Storage::disk('public')->delete($image->image);
                    }
                    $image->delete();
                }
            }
        }

        $notification = [
            'message'    => 'Product updated successfully!',
            'alert-type' => 'success'
        ];
        return redirect()->route('list_product')->with($notification);
    }


    public function delete($id)
    {
        $product = Product::findOrFail($id);
        
        $images = ProductImage::where('product_id', $id)->get();
        foreach ($images as $img) {
            if (Storage::disk('public')->exists($img->image)) {
                Storage::disk('public')->delete($img->image);
            }
        }
        
        ProductImage::where('product_id', $id)->delete();

        $product->delete();

        $notification = [
            'message'    => 'Product Deleted Successfully.',
            'alert-type' => 'success'
        ];
        return redirect()->back()->with($notification);
    }
    
     

}
