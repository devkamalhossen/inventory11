<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseController extends Controller
{
    public function view(){
        $allData = Purchase::orderBy('id','desc')->paginate(5);
        return view('layouts.backend.purchase.purchase_list',compact('allData'));
    }

    public function add(){
        $suppliers = Supplier::all();
        $warehouses = Warehouse::all();
        return view('layouts.backend.purchase.add_purchase',compact('warehouses','suppliers'));
    }

    // search 
    public function searchProduct(Request $request)
    {
        $query = $request->input('query');
        $warehouse_id = $request->input('warehouse_id');

        $products = Product::where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                ->orWhere('code', 'like', "%{$query}%");
            })
            ->when($warehouse_id, function ($q) use ($warehouse_id) {
                $q->where('warehouse_id', $warehouse_id);
            })
            ->select('id', 'name', 'code', 'price', 'product_qty')
            ->limit(10)
            ->get();

        return response()->json($products);
    }


    public function store(Request $request) {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
            'supplier_id' => 'required',
        ]);
        
        try {
            DB::beginTransaction();
    
            $grandTotal = 0;
    
            $purchase = Purchase::create([
                'date'         => $request->date,
                'warehouse_id' => $request->warehouse_id,
                'supplier_id'  => $request->supplier_id,
                'discount'     => $request->discount ?? 0,
                'shipping'     => $request->shipping ?? 0,
                'status'       => $request->status,
                'note'         => $request->note,
                'grand_total'  => 0,
            ]);
    
            // Store Purchase Items & Update Stock
            foreach ($request->products as $productData) {
                $product = Product::findOrFail($productData['id']);
                $netUnitCost = $productData['net_unit_cost'] ?? $product->price;
    
                if ($netUnitCost === null) {
                    throw new \Exception("net_unit_cost is missing for product ID: " . $productData['id']);
                }
    
                $subtotal = ($netUnitCost * $productData['quantity']) - ($productData['discount'] ?? 0);
                $grandTotal += $subtotal;
    
                PurchaseItem::create([
                    'purchase_id'   => $purchase->id,
                    'product_id'    => $productData['id'],
                    'net_unit_cost' => $netUnitCost,
                    'stock'         => $product->product_qty + $productData['quantity'],
                    'quantity'      => $productData['quantity'],
                    'discount'      => $productData['discount'] ?? 0,
                    'subtotal'      => $subtotal,
                ]);
    
                $product->increment('product_qty', $productData['quantity']);
            }
    
            $purchase->update(['grand_total' => $grandTotal + $request->shipping - $request->discount]);
    
            DB::commit();
    
            $notification = array(
                'message'    => 'Purchase stored successfully.',
                'alert-type' => 'success'
            );
            return redirect()->route('view_purchase')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function purchaseDetails($id){
        $purchase = Purchase::with(['supplier','purchaseItems.product'])->find($id);
        return view('layouts.backend.purchase.purchase_details',compact('purchase'));
    }

    public function downloadPdf($id){
        $purchase = Purchase::with(['supplier', 'warehouse', 'purchaseItems.product'])->findOrFail($id);
        $pdf = PDF::loadView('layouts.backend.purchase.pdf_template', compact('purchase'));
        return $pdf->download('purchase_'.$id.'.pdf');

        // return view('layouts.backend.purchase.pdf_template', compact('purchase'));
    }
    

    public function edit($id)
    {
        $editData = Purchase::with('purchaseItems.product')->findOrFail($id);
        $warehouses = Warehouse::all();
        $suppliers = Supplier::all();
        
        return view('layouts.backend.purchase.purchase_edit', compact('editData', 'warehouses', 'suppliers'));
    }
    

    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'warehouse_id' => 'required|exists:warehouses,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'grand_total' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'shipping' => 'nullable|numeric|min:0',
            'status'   => 'required|in:Received,Pending,Ordered',
            'products' => 'required|array',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.net_unit_cost' => 'required|numeric|min:0',
            'products.*.subtotal' => 'required|numeric|min:0',
        ]);
    
        DB::beginTransaction();
    
        try {
            $purchase = Purchase::findOrFail($id);
    
            $purchase->update([
                'date' => $request->date,
                'warehouse_id' => $request->warehouse_id,
                'supplier_id' => $request->supplier_id,
                'discount' => $request->discount ?? 0,
                'shipping' => $request->shipping ?? 0,
                'status' => $request->status,
                'note' => $request->note,
                'grand_total' => $request->grand_total,
            ]);
    
            // Get old purchase items
            $oldPurchaseItems = PurchaseItem::where('purchase_id', $purchase->id)->get();
    
            // Loop through old purchase items and decrement product quantities
            foreach ($oldPurchaseItems as $oldItem) {
                $product = Product::find($oldItem->product_id);
                if ($product) {
                    $product->decrement('product_qty', $oldItem->quantity);
                }
            }
    
            // Delete old purchase items
            PurchaseItem::where('purchase_id', $purchase->id)->delete();
    
            // Loop through new products and insert new purchase items
            foreach ($request->products as $product_id => $productData) {
                // Create new purchase item
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product_id,
                    'net_unit_cost' => $productData['net_unit_cost'],
                    'stock' => $productData['stock'],
                    'quantity' => $productData['quantity'],
                    'discount' => $productData['discount'] ?? 0,
                    'subtotal' => $productData['subtotal'],
                ]);
    
                // Update product stock by incrementing new quantity
                $product = Product::find($product_id);
                if ($product) {
                    $product->increment('product_qty', $productData['quantity']); 
                }
            }
    
            DB::commit();
    
            $notification = [
                'message' => 'Purchase updated successfully.',
                'alert-type' => 'success'
            ];
            return redirect()->route('view_purchase')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function delete($id) {
        try {
            DB::beginTransaction();
            $purchase = Purchase::findOrFail($id);
            $purchaseItems = PurchaseItem::where('purchase_id', $id)->get();
    
            foreach ($purchaseItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->decrement('product_qty', $item->quantity);
                }
            }
    
            PurchaseItem::where('purchase_id', $id)->delete();
            $purchase->delete();
    
            DB::commit();
    
            return redirect()->route('view_purchase')->with([
                'message'    => 'Purchase deleted successfully.',
                'alert-type' => 'success'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('view_purchase')->with([
                'message'    => 'Error: ' . $e->getMessage(),
                'alert-type' => 'error'
            ]);
        }
    }
    

}
