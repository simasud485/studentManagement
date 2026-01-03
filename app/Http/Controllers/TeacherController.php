<?php

namespace App\Http\Controllers;

use App\Models\Teacher;

class TeacherController extends Controller
{
    //
    public function index()
    {
        return Teacher::all();
    }

    // add record
    public function add()
    {
        $item = new Teacher;
        $item->name = 'ABC';
        $item->save();

        return 'Added successfully.';
    }

    // retrieve single record
    public function show($id)
    {
        $item = Teacher::findOrFail($id);

        return $item;
    }

    // Update record
    public function update($id)
    {
        $item = Teacher::findOrFail($id);
        $item->name = 'Masud';
        $item->update();

        return 'Updated Successfully.';
    }

    // Delete a record
    public function delete($id)
    {
        $item = Teacher::findOrFail($id);
        $item->delete();

        return 'Deleted Successfully.';
    }
}
