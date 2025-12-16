<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::all();
        return view('programs.index', compact('programs'));
    }

    public function create()
    {
        return view('programs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'program_name' => 'required|string|max:255',
            'department'   => 'required|string|max:255',
            'description'  => 'nullable|string',
        ]);

        Program::create($request->all());

        return redirect()->route('programs.index')
                         ->with('success', 'Program added successfully');
    }

    public function show(Program $program)
    {
        return view('programs.show', compact('program'));
    }

    public function edit(Program $program)
    {
        return view('programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $request->validate([
            'program_name' => 'required|string|max:255',
            'department'   => 'required|string|max:255',
        ]);

        $program->update($request->all());

        return redirect()->route('programs.index')
                         ->with('success', 'Program updated successfully');
    }

    public function destroy(Program $program)
    {
        $program->delete();

        return redirect()->route('programs.index')
                         ->with('success', 'Program deleted successfully');
    }
}