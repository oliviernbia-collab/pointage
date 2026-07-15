<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('employes')->with('responsable')->orderBy('nom')->get();

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        $managers = User::where('role', 'manager')->orderBy('name')->get();

        return view('departments.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:departments,nom'],
            'responsable_id' => ['nullable', 'exists:users,id'],
        ]);

        Department::create($data);

        return redirect()->route('departments.index')->with('succes', 'Département créé avec succès.');
    }

    public function edit(Department $department)
    {
        $managers = User::where('role', 'manager')->orderBy('name')->get();

        return view('departments.edit', compact('department', 'managers'));
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255', Rule::unique('departments', 'nom')->ignore($department->id)],
            'responsable_id' => ['nullable', 'exists:users,id'],
        ]);

        $department->update($data);

        return redirect()->route('departments.index')->with('succes', 'Département mis à jour avec succès.');
    }
}
