<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentAddRequest;
use App\Models\Student;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Request;

class StudentController extends Controller
{
    //
    public function index(Request $request)
    {
        // $students = Student::all();
        $students = Student::when($request->search, fn ($query) => $query->whereAny([
            'name',
            'email',
            'age',
            'date_of_birth',
            'gender',
            'score'], 'LIKE', "%$request->search%")
        )->paginate(15)->withQueryString();

        return view('students.index', compact('students'));
    }

    // Add new student entry method
    public function create(StudentAddRequest $request)
    {
        // Initialize the image path as null
        $imagePath = null;

        // Check if a file was actually uploaded
        if ($request->hasFile('image')) {
            // Store the image in the 'public/photos' directory
            // This returns the path: photos/filename.jpg
            $imagePath = $request->file('image')->store('photos', 'public');
        }
        // add new student
        $student = new Student;
        $student->name = $request->name;
        $student->email = $request->email;
        $student->age = $request->age;
        $student->date_of_birth = $request->date_of_birth;
        $student->gender = $request->gender;
        $student->score = $request->score;
        $student->image = $imagePath;
        $student->save();

        // Redirect with a success message
        return redirect('student')->with('success', 'Student registered successfully!');

    }

    public function edit(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        return view('students.edit', compact('student'));
    }

    public function update(StudentAddRequest $request, $id)
    {
        $student = Student::findOrFail($id);

        // Update text fields
        $student->name = $request->name;
        $student->email = $request->email;
        $student->age = $request->age;
        $student->date_of_birth = $request->date_of_birth;
        $student->gender = $request->gender;
        $student->score = $request->score;

        // Handle Image Update
        if ($request->hasFile('image')) {
            // Delete the old image file if it exists in storage
            if ($student->image) {
                Storage::disk('public')->delete($student->image);
            }

            // Store the new image and update the path in the database
            $student->image = $request->file('image')->store('photos', 'public');
        }

        // Update all changes
        $student->update(); // or $student->update();

        return redirect('student')->with('success', 'Student updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        // find student
        $student = Student::findOrFail($id);

        // check image is available or not
        if ($student->image) {
            // Delete the file from the 'public' disk
            Storage::disk('public')->delete($student->image);
        }

        // finally delete student
        $student->delete();

        return redirect('student')->with('success', 'Student deleted successfully!');

    }

    // softDeletes features
    public function softDeletesData()
    {
        Student::findOrFail(100)->delete();

        return 'Soft delete successfully.';
    }

    // forceDeletes features
    public function forceDeletesData()
    {
        Student::findOrFail(100)->forceDelete();

        return 'Force delete successfully.';
    }

    // queryScope
    public function genderMale()
    {
        $items = Student::male(25)->get();

        return $items;
    }

    public function genderFemale()
    {
        $items = Student::female()->get();

        return $items;
    }

    // // Use where conditions
    public function whereConditions()
    {
        // ///////////Using where conditions
        // Find age>18
        // $items = Student::where('age', '>', 18)->get();

        // Find students whose score >=50 and age>18
        // $items = Student::where('age', '>', 18)
        //     ->where('score', '>=', 50)
        //     ->get();

        // find students whose score at least 50 and whose age is either <20 or >30
        // $items = Student::where('score', '>=', 50)
        //     ->where(function ($query) {
        //         $query->where('age', '<', 20)
        //             ->orWhere('age', '>', 30);
        //     })
        //     ->get();

        // find all students whose age between 18 to 25
        // $items = Student::whereBetween('age', [18, 25])
        //     ->get();

        // find all students whose age not between 18 to 25
        // $items = Student::whereNotBetween('age', [18, 25])
        //     ->get();

        // find all students based on their ID
        // $items = Student::whereIn('id', [1, 2, 3, 4, 5])
        //     ->get();

        // find all students except some IDs
        // $items = Student::whereNotIn('id', [1, 2, 3, 4, 5])
        //     ->get();

        // //////////Using whereAll and whereAny conditions ////////////

        // Find all students whose age =25 or score =25
        // $items = Student::whereAny(['age', 'score'], 25)
        //     ->get();

        // Find all students whose id, age and score is 25
        $items = Student::whereAll(['id', 'age', 'score'], 25)
            ->get();

        return $items;
    }

    // //Eloquent ORM data control
    public function addData()
    {
        $items = new Student; // create new instance for Student Model
        // id, name, email, age, created_at, updated_at, date_of_birth, gender, score, user_id
        $items->name = 'test';
        $items->email = 'test@gmail.com';
        $items->age = 25;
        $items->date_of_birth = '2010-01-01';
        $items->gender = 'm';
        $items->score = 66;
        $items->save();

        return 'Data added successfully.';
    }

    public function getData()
    {
        // to fetch all students column field
        $items = Student::all();

        // $items = Student::select('id', 'name', 'email')->get();

        // find single row of results using id
        // $items = Student::select('id', 'name')
        //     ->where('id', 55)
        //     ->get();

        // find single row of results using id, best to using first for one record search
        // $items = Student::select('id', 'name')
        //     ->where('id', 55)
        //     ->first();

        // when we filter database in case of id with where condition, best way to use find(),
        // where laravel in background search based on id
        // $items = Student::select('id', 'name', 'age')
        //     ->find(55);

        // to fetch all deleted data from trashed
        // $items = Student::onlyTrashed()->get();

        // to fetch all data with trashed
        // $items = Student::withTrashed()->get();

        // to restore the trashed data back
        // $items = Student::withTrashed()->find(100)->restore();

        return $items;
    }

    public function updateData()
    {
        $item = Student::find(5);
        $item->name = 'Masud';
        $item->age = 40;
        $item->score = 95;
        $item->update();

        return 'Data updated.';

    }

    public function deleteData()
    {
        $item = Student::find(201);
        $item->delete();

        return 'Deleted Successfully.';
    }

    public function aboutus($id, $name)
    {
        return 'Code with ID No: '.$id.' Name: '.$name;
    }

    public function student($id, $name)
    {
        // open a view from controller
        return view('student', compact('id', 'name'));
    }
}
