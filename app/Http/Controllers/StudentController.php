<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;


class StudentController extends Controller
{
public function index()
{
$students = [
['id' => 1, 'name' => 'Juan Dela Cruz', 'strand' => 'STEM'],
['id' => 2, 'name' => 'Maria Santos', 'strand' => 'HUMSS'],
];
return view('students.index', compact('students'));
    }
        public function show($id)
        {
        return "Showing student with ID: " . $id;
        }
        public function store(Request $request)
        {
        return "Student added successfully.";
        }
        public function update($id)
        {
        return "Student with ID {$id} updated.";
        }
        public function destroy($id)
        {
        return "Student with ID {$id} deleted.";
        }
        public function byStrand($strands)
        {
        return "Students in strand {$strands} retrieved.";
        }
}