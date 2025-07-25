<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BranchController;
Route::get('/branch', [BranchController::class, 'lists']);
Route::post('/branch/add', [BranchController::class, 'create']);
Route::post('/branch/update', [BranchController::class, 'update']);
Route::post('/branch/delete', [BranchController::class, 'delete']);

use App\Http\Controllers\PositionController;
Route::get('/position', [PositionController::class, 'lists']);
Route::post('/position/add', [PositionController::class, 'create']);
Route::post('/position/update', [PositionController::class, 'update']);
Route::post('/position/delete', [PositionController::class, 'delete']);

use App\Http\Controllers\StaffController;
Route::get('/staff', [StaffController::class, 'lists']);
Route::post('/staff/add', [StaffController::class, 'create']);
Route::post('/staff/update', [StaffController::class, 'update']);
Route::post('/staff/delete', [StaffController::class, 'delete']);

use App\Http\Controllers\UsersController;
Route::get('/users', [UsersController::class, 'lists']);
Route::post('/users/add', [UsersController::class, 'create']);
Route::post('/users/update', [UsersController::class, 'update']);
Route::post('/users/delete', [UsersController::class, 'delete']);

use App\Http\Controllers\CategoryController;
Route::get('/category', [CategoryController::class, 'lists']);
Route::post('/category/add', [CategoryController::class, 'create']);
Route::post('/category/update', [CategoryController::class, 'update']);
Route::post('/category/delete', [CategoryController::class, 'delete']);

use App\Http\Controllers\ProductController;
Route::get('/product', [ProductController::class, 'lists']);
Route::post('/product/add', [ProductController::class, 'create']);
Route::post('/product/update', [ProductController::class, 'update']);
Route::post('/product/delete', [ProductController::class, 'delete']);

use App\Http\Controllers\InvoiceController;
Route::get('/invoice', [InvoiceController::class, 'lists']);
Route::post('/invoice/add', [InvoiceController::class, 'create']);
Route::post('/invoice/update', [InvoiceController::class, 'update']);
Route::post('/invoice/delete', [InvoiceController::class, 'delete']);

use App\Http\Controllers\InvoiceItemController;
Route::get('/invoice-item', [InvoiceItemController::class, 'lists']);
Route::post('/invoice-item/add', [InvoiceItemController::class, 'create']);
Route::post('/invoice-item/update', [InvoiceItemController::class, 'update']);
Route::post('/invoice-item/delete', [InvoiceItemController::class, 'delete']);