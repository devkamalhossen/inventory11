<?php

namespace App\Http\Controllers;

use Image;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;

class BrandController extends Controller
{
    public function view(){
        $allData = Brand::orderBy('id','desc')->paginate(5);
        return view('layouts.backend.brand.view_brand',compact('allData'));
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
            Storage::disk('public')->makeDirectory('upload/brandimg/');

            $imageName = Str::slug($validated['name']) . '-' . time() . '.' . $request->file('image')->extension();
            $imagePath = $request->file('image')->storeAs('upload/brandimg/', $imageName, 'public');

            Log::info('Image stored successfully: ' . $imagePath);

            Brand::create([
                'name' => $validated['name'],
                'image' => $imagePath,
            ]);

            return redirect()->route('view_brand')->with([
                'message' => 'Brand created successfully!',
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
        Log::info('Update method called for Brand ID: ' . $id);
    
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
            $brand = Brand::findOrFail($id);
            $oldImagePath = $brand->image;
    
            $brand->name = $validated['name'];
    
            if ($request->hasFile('image')) {
                $imageName = Str::slug($validated['name']) . '-' . time() . '.' . $request->file('image')->extension();
                $imagePath = $request->file('image')->storeAs('upload/brandimg/', $imageName, 'public');
                
                $brand->image = $imagePath;
    
                if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                    Storage::disk('public')->delete($oldImagePath);
                    Log::info('Old image deleted: ' . $oldImagePath);
                }
            }
    
            $brand->save();
    
            Log::info('Brand updated successfully: ' . $brand->id);
    
            return redirect()->route('view_brand')->with([
                'message' => 'Brand updated successfully!',
                'alert-type' => 'success'
            ]);
    
        } catch (\Exception $e) {
            Log::error('Brand update failed: ' . $e->getMessage());
    
            return back()->with([
                'message' => 'Error: ' . $e->getMessage(),
                'alert-type' => 'error'
            ])->withInput();
        }
    }


    public function delete($id)
    {
        try {
            $deleteData = Brand::findOrFail($id);
            
            $imagePath = $deleteData->image;
            $fullPath = storage_path('app/public/' . $imagePath);
            
            Log::info("Attempting to delete image at path: " . $fullPath);
            
            $allowedPath = storage_path('app/public/upload/brandimg/');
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
                'message' => 'Brand deleted successfully!',
                'alert-type' => 'success',
            ];
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            $notification = [
                'message' => 'Brand not found!',
                'alert-type' => 'error',
            ];
        } catch (\Exception $e) {
            Log::error("Error deleting brand: " . $e->getMessage());
            $notification = [
                'message' => 'Error deleting brand: ' . $e->getMessage(),
                'alert-type' => 'error',
            ];
        }
    
        return redirect()->back()->with($notification);
    }

}
