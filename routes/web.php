<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\SaleReturnController;
use App\Http\Controllers\PurchaseReturnController;


Route::get('/', function () {
    // return view('welcome');
    return view('auth.login');
});

Route::get('/dashboard', function () {
    // return view('dashboard');
    return view('layouts.admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    //Category routing
    Route::controller(CategoryController::class)->prefix('category')->group(function(){
        Route::get('/view','view')->name('view_category');
        Route::post('/store','store')->name('store_category');
        Route::post('/update/{id}','update')->name('update_category');
        Route::get('/delete/{id}','delete')->name('delete_category');
    });

    //Brand routing
    Route::controller(BrandController::class)->prefix('brand')->group(function(){
        Route::get('/view','view')->name('view_brand');
        Route::post('/store','store')->name('store_brand');
        Route::post('/update/{id}','update')->name('update_brand');
        Route::get('/delete/{id}','delete')->name('delete_brand');
    });

    //Warehouse routing
    Route::controller(WarehouseController::class)->prefix('warehouse')->group(function(){
        Route::get('/view','view')->name('view_warehouse');
        Route::post('/store','store')->name('store_warehouse');
        Route::post('/update/{id}','update')->name('update_warehouse');
        Route::get('/delete/{id}','delete')->name('delete_warehouse');
    });

    //Supplier routing
    Route::controller(SupplierController::class)->prefix('supplier')->group(function(){
        Route::get('/view','view')->name('view_supplier');
        Route::post('/store','store')->name('store_supplier');
        Route::post('/update/{id}','update')->name('update_supplier');
        Route::get('/delete/{id}','delete')->name('delete_supplier');
    });

    //Customers routing
    Route::controller(CustomersController::class)->prefix('customer')->group(function(){
        Route::get('/view','view')->name('view_customer');
        Route::post('/store','store')->name('store_customer');
        Route::post('/update/{id}','update')->name('update_customer');
        Route::get('/delete/{id}','delete')->name('delete_customer');
    });
    
    //Product routing
    Route::controller(ProductController::class)->prefix('product')->group(function () {
        Route::get('/list', 'list')->name('list_product');
        Route::get('/add', 'add')->name('add_product');
        Route::post('/store', 'store')->name('store_product');
        Route::get('/edit/{id}', 'edit')->name('edit_product');
        Route::post('/update/{id}', 'update')->name('update_product');
        Route::get('/delete/{id}', 'delete')->name('delete_product');
        Route::get('/details/{id}', 'ProductDetails')->name('details_product');
    });

    //Purchase routing
    Route::controller(PurchaseController::class)->prefix('purchase')->group(function () {
        Route::get('/view', 'view')->name('view_purchase');
        Route::get('/add', 'add')->name('add_purchase');
        Route::post('/store', 'store')->name('store_purchase');
        Route::get('/edit/{id}', 'edit')->name('edit_purchase');
        Route::post('/update/{id}', 'update')->name('update_purchase');
        Route::get('/delete/{id}', 'delete')->name('delete_purchase');
        Route::get('/details/{id}', 'purchaseDetails')->name('details_purchase');
        Route::get('/pdf-download/{id}', 'downloadPdf')->name('download_pdf');
        // search 
        Route::get('/purchase/product-search', 'searchProduct')->name('purchase.product.search');
    });

    //Return Purchase routing
    Route::controller(PurchaseReturnController::class)->prefix('purchase-return')->group(function () {
        Route::get('/view', 'view')->name('view_purchase_return');
        Route::get('/add', 'add')->name('add_purchase_return');
        Route::post('/store', 'store')->name('store_purchase_return');
        Route::get('/edit/{id}', 'edit')->name('edit_purchase_return');
        Route::post('/update/{id}', 'update')->name('update_purchase_return');
        Route::get('/delete/{id}', 'delete')->name('delete_purchase_return');
        Route::get('/details/{id}', 'purchaseReturnDetails')->name('details_purchase_return');
        Route::get('/pdf-download/{id}', 'downloadPdf')->name('download_pdf_return');
    });

    //Sale routing
    Route::controller(SaleController::class)->prefix('sale')->group(function () {
        Route::get('/view', 'view')->name('view_sale');
        Route::get('/add', 'add')->name('add_sale');
        Route::post('/store', 'store')->name('store_sale');
        Route::get('/edit/{id}', 'edit')->name('edit_sale');
        Route::post('/update/{id}', 'update')->name('update_sale');
        Route::get('/delete/{id}', 'delete')->name('delete_sale');
        Route::get('/details/{id}', 'saleDetails')->name('details_sale');
        Route::get('/pdf-download/{id}', 'downloadPdf')->name('download_pdf_sale');
    });

    //Sale return routing
    Route::controller(SaleReturnController::class)->prefix('sale-return')->group(function () {
        Route::get('/view', 'view')->name('view_sale_return');
        Route::get('/add', 'add')->name('add_sale_return');
        Route::post('/store', 'store')->name('store_sale_return');
        Route::get('/edit/{id}', 'edit')->name('edit_sale_return');
        Route::post('/update/{id}', 'update')->name('update_sale_return');
        Route::get('/delete/{id}', 'delete')->name('delete_sale_return');
        Route::get('/details/{id}', 'saleReturnDetails')->name('details_sale_return');
        Route::get('/pdf-download/{id}', 'downloadPdf')->name('download_pdf_sale_return');
    });

    //Transfer
    Route::controller(TransferController::class)->prefix('transfer')->group(function () {
        Route::get('/view', 'view')->name('view_transfer');
        Route::get('/add', 'add')->name('add_transfer');
        Route::post('/store', 'store')->name('store_transfer');
        Route::get('/edit/{id}', 'edit')->name('edit_transfer');
        Route::post('/update/{id}', 'update')->name('update_transfer');
        Route::get('/delete/{id}', 'delete')->name('delete_transfer');
        Route::get('/details/{id}', 'transferDetails')->name('details_transfer');
        Route::get('/pdf-download/{id}', 'downloadPdf')->name('download_pdf_transfer');
    });

    //Transfer
    Route::controller(ReportController::class)->prefix('report')->group(function () {
        Route::get('/due-list', 'dueList')->name('view_due');
        Route::get('/view', 'view')->name('view_report');
        Route::get('/purchase-return', 'purchaseReturnReport')->name('purchase_return_report');
        Route::get('/sale', 'saleReport')->name('sale_report');
        Route::get('/sale-return', 'saleReturnReport')->name('sale_return_report');
        Route::get('/stock', 'stockReport')->name('stock_report');
    });
    
    // Date Range Filter
    Route::get('/filter-purchases', [ReportController::class, 'filterPurchases'])->name('filter.purchases');
    Route::get('/filter-sales', [ReportController::class, 'filterSales'])->name('filter.sales');

});

require __DIR__.'/auth.php';
