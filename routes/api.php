<?php

use App\Http\Controllers\Api\{DepartmentController as ApiDepartmentController, EmployeeController as ApiEmployeeController};


Route::middleware('auth:sanctum')->group(function () {
Route::apiResource('departments', ApiDepartmentController::class);
Route::apiResource('employees', ApiEmployeeController::class);
});