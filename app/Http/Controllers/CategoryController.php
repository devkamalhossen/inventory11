<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;

class CategoryController extends Controller
{
    public function view(){
        $allData = Category::orderBy('id','desc')->paginate(5);
        return view('layouts.backend.category.view_category',compact('allData'));
    }
    

    public function store(Request $request) {
        Log::info('Store method called');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048',
                'dimensions:max_width=5000,max_height=5000',
            ],
        ]);

        try {
            Storage::disk('public')->makeDirectory('upload/categoryimg');

            $imageName = Str::slug($validated['name']) . '-' . time() . '.' . $request->file('image')->extension();
            $imagePath = $request->file('image')->storeAs('upload/categoryimg', $imageName, 'public');

            Log::info('Image stored successfully: ' . $imagePath);

            Category::create([
                'name' => $validated['name'],
                'image' => $imagePath,
            ]);

            return redirect()->route('view_category')->with([
                'message' => 'Category created successfully!',
                'alert-type' => 'success'
            ]);

        } catch (\Exception $e) {
            Log::error('Image upload failed: ' . $e->getMessage());

            return back()->with([
                'message' => 'Error: ' . $e->getMessage(),
                'alert-type' => 'error'
            ])->withInput();
        }
    }

    

    public function update(Request $request, $id) {
        Log::info('Update method called for category ID: ' . $id);
    
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => [
                'sometimes',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048',
                'dimensions:max_width=5000,max_height=5000',
            ],
        ]);
    
        try {
            $category = Category::findOrFail($id);
            $oldImagePath = $category->image;
    
            $category->name = $validated['name'];
    
            if ($request->hasFile('image')) {
                $imageName = Str::slug($validated['name']) . '-' . time() . '.' . $request->file('image')->extension();
                $imagePath = $request->file('image')->storeAs('upload/categoryimg', $imageName, 'public');
                
                $category->image = $imagePath;
    
                if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                    Storage::disk('public')->delete($oldImagePath);
                    Log::info('Old image deleted: ' . $oldImagePath);
                }
            }
    
            $category->save();
    
            Log::info('Category updated successfully: ' . $category->id);
    
            return redirect()->route('view_category')->with([
                'message' => 'Category updated successfully!',
                'alert-type' => 'success'
            ]);
    
        } catch (\Exception $e) {
            Log::error('Category update failed: ' . $e->getMessage());
    
            return back()->with([
                'message' => 'Error: ' . $e->getMessage(),
                'alert-type' => 'error'
            ])->withInput();
        }
    }



    public function delete($id)
    {
        try {
            $deleteData = Category::findOrFail($id);
            
            $imagePath = $deleteData->image;
            $fullPath = storage_path('app/public/' . $imagePath);
            
            Log::info("Attempting to delete image at path: " . $fullPath);
            
            $allowedPath = storage_path('app/public/upload/categoryimg');
            if (!Str::startsWith($fullPath, $allowedPath)) {
                throw new \Exception('Invalid image path - outside allowed directory');
            }
    
            if (Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
                Log::info("Successfully deleted image: " . $imagePath);
            } else {
                Log::warning("Image file not found: " . $imagePath);
            }
    
            $deleteData->delete();
    
            $notification = [
                'message' => 'Category deleted successfully!',
                'alert-type' => 'success',
            ];
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            $notification = [
                'message' => 'Category not found!',
                'alert-type' => 'error',
            ];
        } catch (\Exception $e) {
            Log::error("Error deleting category: " . $e->getMessage());
            $notification = [
                'message' => 'Error deleting category: ' . $e->getMessage(),
                'alert-type' => 'error',
            ];
        }
    
        return redirect()->back()->with($notification);
    }



}
