<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Product;
use App\Models\Transfer;
use App\Models\Warehouse;
use App\Models\TransferItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TransferController extends Controller
{
    public function view(){
        $allData = Transfer::with(['transferItems.product'])
        ->orderBy('id','desc')->paginate(5);
        return view('layouts.backend.transfer.view_transfer',compact('allData'));
    }

    public function add(){
        $warehouses = Warehouse::all();
        return view('layouts.backend.transfer.add_transfer',compact('warehouses'));
    }
    



    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'from_warehouse_id' => 'required|exists:warehouses,id',
            'to_warehouse_id' => 'required|exists:warehouses,id',
            'status' => 'required|in:Received,Pending,Ordered',
            'note' => 'nullable|string',
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:1',
            'products.*.discount' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Create the transfer record
            $transfer = Transfer::create([
                'date' => $request->date,
                'from_warehouse_id' => $request->from_warehouse_id,
                'to_warehouse_id' => $request->to_warehouse_id,
                'status' => $request->status,
                'note' => $request->note,
                'discount' => $request->discount,
                'shipping' => $request->shipping,
                'grand_total' => 0,
            ]);

            foreach ($request->products as $productData) {
                $product = Product::findOrFail($productData['id']);
                $netUnitCost = $product->price;
                $quantity = $productData['quantity'];
                $discount = $productData['discount'] ?? 0;
                $subtotal = ($netUnitCost * $quantity) - $discount;

                TransferItem::create([
                    'transfer_id' => $transfer->id,
                    'product_id' => $productData['id'],
                    'net_unit_cost' => $netUnitCost,
                    'stock' => $product->product_qty,
                    'quantity' => $quantity,
                    'discount' => $discount,
                    'subtotal' => $subtotal,
                ]);

                // Decrement stock from 'from_warehouse'
                Product::where('id', $productData['id'])
                    ->where('warehouse_id', $request->from_warehouse_id)
                    ->decrement('product_qty', $quantity);

                // Check if the product exists in 'to_warehouse'
                $existingProduct = Product::where('name', $product->name)
                    ->where('brand_id', $product->brand_id)
                    ->where('warehouse_id', $request->to_warehouse_id)
                    ->first();

                if ($existingProduct) {
                    // If exists, update quantity
                    $existingProduct->increment('product_qty', $quantity);
                } else {
                    // If not exists, create new without 'code'
                    Product::create([
                        'name' => $product->name,
                        'brand_id' => $product->brand_id,
                        'warehouse_id' => $request->to_warehouse_id,
                        'price' => $product->price,
                        'product_qty' => $quantity,
                        'status' => 1, // Assuming active status
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('view_transfer')->with([
                'message' => 'Transfer stored successfully.',
                'alert-type' => 'success',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }




    public function transferDetails($id){
        $transfer = Transfer::with(['transferItems.product'])->findOrFail($id);
        $product = Product::find($transfer->product_id);
        $fromWarehouse = Warehouse::find($transfer->from_warehouse_id);
        $toWarehouse = Warehouse::find($transfer->to_warehouse_id);

        return view('layouts.backend.transfer.transfer_details',compact(
            'transfer',
            'product',
            'fromWarehouse',
            'toWarehouse'
        ));
    }

    public function downloadPdf($id)
    {
        $transfer = Transfer::with(['fromWarehouse', 'toWarehouse', 'transferItems.product'])
            ->findOrFail($id);
        $pdf = PDF::loadView('layouts.backend.transfer.transfer_pdf', compact('transfer'));
    
        return $pdf->download('transfer_' . $id . '.pdf');
    }
    

    public function edit($id)
    {
        $editData = Transfer::with(['fromWarehouse', 'toWarehouse', 'transferItems.product'])
        ->findOrFail($id);
        $warehouses = Warehouse::all();
        return view('layouts.backend.transfer.edit_transfer', compact('editData','warehouses'));
    }




    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $transfer = Transfer::findOrFail($id);

            // Restore previous stock (Reversing stock changes)
            $oldTransferItems = TransferItem::where('transfer_id', $transfer->id)->get();
            foreach ($oldTransferItems as $oldItem) {
                Product::where('id', $oldItem->product_id)
                    ->where('warehouse_id', $transfer->from_warehouse_id)
                    ->increment('product_qty', $oldItem->quantity); // Restore from warehouse stock

                Product::where('id', $oldItem->product_id)
                    ->where('warehouse_id', $transfer->to_warehouse_id)
                    ->decrement('product_qty', $oldItem->quantity); // Restore to warehouse stock
            }

            // Delete old transfer items to prevent duplicate entries
            TransferItem::where('transfer_id', $transfer->id)->delete();

            // Update the transfer record
            $transfer->update([
                'date' => $request->date,
                'status' => $request->status,
                'note' => $request->note,
                'discount' => $request->discount,
                'shipping' => $request->shipping,
                'grand_total' => $request->grand_total,
            ]);

            // Add new transfer items
            foreach ($request->products as $productId => $productData) {
                $product = Product::find($productId);
                if (!$product) {
                    throw new \Exception("Product ID {$productId} not found.");
                }

                // Create new transfer item
                $transferItem = TransferItem::create([
                    'transfer_id' => $transfer->id,
                    'product_id' => $productId,
                    'net_unit_cost' => $product->cost ?? 0,
                    'stock' => $product->product_qty,
                    'quantity' => $productData['quantity'],
                    'discount' => $productData['discount'] ?? 0,
                    'subtotal' => $productData['subtotal'],
                ]);

                // Apply new stock changes
                Product::where('id', $productId)
                    ->where('warehouse_id', $transfer->from_warehouse_id)
                    ->decrement('product_qty', $productData['quantity']);

                Product::where('warehouse_id', $transfer->to_warehouse_id)
                    ->increment('product_qty', $productData['quantity']);
            }

            DB::commit();

            return redirect()->route('view_transfer')->with([
                'message' => 'Transfer updated successfully.',
                'alert-type' => 'success',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with([
                'message' => 'Error updating transfer: ' . $e->getMessage(),
                'alert-type' => 'error',
            ]);
        }
    }




    public function delete($id)
    {
        try {
            DB::beginTransaction();
    
            $transfer = Transfer::findOrFail($id);
            $transferItems = TransferItem::where('transfer_id', $transfer->id)->get();
    
            foreach ($transferItems as $item) {
                Product::where('id', $item->product_id)
                    ->where('warehouse_id', $transfer->from_warehouse_id)
                    ->increment('product_qty', $item->quantity);
    
                Product::where('warehouse_id', $transfer->to_warehouse_id)
                    ->decrement('product_qty', $item->quantity);
            }
    
            TransferItem::where('transfer_id', $transfer->id)->delete();
            $transfer->delete();
    
            DB::commit();
    
            return redirect()->route('view_transfer')->with([
                'message'    => 'Transfer deleted successfully.',
                'alert-type' => 'success'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
    
            return redirect()->route('view_transfer')->with([
                'message'    => 'Error deleting transfer: ' . $e->getMessage(),
                'alert-type' => 'error'
            ]);
        }
    }
    

    

}
