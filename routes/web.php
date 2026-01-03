<?php

use App\Http\Controllers\SecondTestController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TestController;
use App\Models\Teacher;
use Illuminate\Support\Facades\Route;

// Student view page
Route::prefix('student')->controller(StudentController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::view('add', 'students.add');
        Route::post('create', 'create');
        // --- Edit Routes ---
        // Route to show the edit form (e.g., /student/edit/5)
        Route::get('edit/{id}', 'edit');

        // Route to handle the update logic (e.g., /student/update/5)
        Route::post('update/{id}', 'update');
        Route::delete('delete/{id}', 'destroy');

    });

// soft delete
Route::delete('soft-Delete', [StudentController::class, 'softDeletesData']);
// force delete
Route::delete('force-Delete', [StudentController::class, 'forceDeletesData']);

// //////queryScope male, female
Route::get('male-Students', [StudentController::class, 'genderMale']);
Route::get('female-Students', [StudentController::class, 'genderFemale']);

// //////////Eloquent ORM data control
Route::post('add-Data', [StudentController::class, 'addData']);
Route::get('get-Data', [StudentController::class, 'getData']);
Route::post('update-Data', [StudentController::class, 'updateData']);
Route::delete('delete-Data', [StudentController::class, 'deleteData']);

// / Use where conditions
Route::get('where-conditions', [StudentController::class, 'whereConditions']);

// /////////////////////////

// Directly fetch data from route
Route::get('teachers', function () {
    return Teacher::all();
});

// fetch data using Route-Controller-Model
Route::get('teachers-info', [TeacherController::class, 'index']);

// Basic CRUD operations
Route::post('add-teacher', [TeacherController::class, 'add']);
Route::get('show-teacher/{id}', [TeacherController::class, 'show']);
Route::post('update-teacher/{id}', [TeacherController::class, 'update']);
Route::delete('delete-teacher/{id}', [TeacherController::class, 'delete']);
// Route::get('/', function () {
//     return view('welcome');
// });

// ******* Check controller with group function in a same controller*************

// Route::get('students', [StudentController::class, 'index']);

// Route::get('about-student', [StudentController::class, 'aboutus']);

// Route::controller(StudentController::class)->group(function () {
//     Route::get('students', 'index');

//     Route::get('about-student', 'aboutus');
// });

// *********/ Passing Route data to controller *******////////
Route::controller(StudentController::class)->group(function () {
    Route::get('students', 'index');

    Route::get('student-info/{id}/{name}', 'student');
});
// ******* invokable controller
Route::get('invoke', TestController::class);

// Resource controller
Route::resource('resource-test', SecondTestController::class);

// Route::resource('resource-test/{id}', SecondTestController::class);

// ////
Route::get('/home', function () {
    return view('home');
});

Route::get('student-info', function () {
    return view('student');
});

Route::get('/', function () {
    return 'Hello Laravel users.';
});

Route::get('about', function () {
    return 'About Us!';
});

// Route grouping and Naming
Route::prefix('details')->group(function () {
    Route::get('students', function () {
        return 'this is students.';
    })->name('students-Details');

    Route::get('teachers', function () {
        return 'this is teachers';
    })->name('teachers-Details');
});

// Route parameters, fallback
Route::get('student/{id}/{reg}', function ($id, $reg) {
    return 'Student number is '.$id.' and registration number is '.$reg;
});

// Route::fallback(function () {
//     return 'This page not found, please try again!';
// });

// Introduction to view and passing data from Route to view
// Route::get('about-us', function () {
//     $name = 'tester';
//     $email = 'test@gmail.com';

//     // return view('aboutus')->with('name', $name)->with('email', $email); // Method 1

//     // return view('aboutus', compact('name', 'email')); // Method 2

//     return view('aboutus', ['name' => $name, 'email' => $email]);

// });

// Route::view('contact-us', 'contactus', ['name' => 'tester', 'email' => 'test@gmail.com']);

// Fetch Route parameters to view
Route::get('about-us/{name}/{id}', function ($name, $id) {
    // $name = 'tester';
    // $email = 'test@gmail.com';

    // return view('aboutus')->with('name', $name)->with('email', $email); // Method 1

    // return view('aboutus', compact('name', 'email')); // Method 2

    // return view('aboutus', ['name' => $name, 'email' => $email]);
    return view('aboutus', compact('name', 'id'));

});

// Using laravel Eco system
Route::view('contact-us/{name}/{id}', 'contactus');
