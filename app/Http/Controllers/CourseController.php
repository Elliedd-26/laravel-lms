<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Professor;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        // 加载教授关系，避免 N+1 查询
        $courses = Course::with('professor')->get();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $professors = Professor::all(); // 获取教授用于下拉框
        return view('courses.create', compact('professors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable|string',
            'professor_id' => 'nullable|exists:professors,id',
        ]);

        Course::create([
            'name' => $request->name,
            'description' => $request->description,
            'professor_id' => $request->professor_id,
        ]);

        return redirect()->route('courses.index')->with('success', 'Course created successfully!');
    }

    public function show(Course $course)
    {
        $course->load('professor');
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $professors = Professor::all();
        return view('courses.edit', compact('course', 'professors'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable|string',
            'professor_id' => 'nullable|exists:professors,id',
        ]);

        $course->update([
            'name' => $request->name,
            'description' => $request->description,
            'professor_id' => $request->professor_id,
        ]);

        return redirect()->route('courses.index')->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
    }
}
