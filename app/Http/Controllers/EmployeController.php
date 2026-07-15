<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeController extends Controller
{
    public function index()
    {
        $employes = User::with('department')->orderBy('name')->paginate(15);

        return view('employes.index', compact('employes'));
    }

    public function create()
    {
        $departments = Department::orderBy('nom')->get();

        return view('employes.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $data = $this->validerDonnees($request);

        $data['password'] = $data['password'] ?? 'password';

        User::create($data);

        return redirect()->route('employes.index')->with('succes', 'Employé créé avec succès.');
    }

    public function edit(User $employe)
    {
        $departments = Department::orderBy('nom')->get();

        return view('employes.edit', ['employe' => $employe, 'departments' => $departments]);
    }

    public function update(Request $request, User $employe)
    {
        $data = $this->validerDonnees($request, $employe->id);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $employe->update($data);

        return redirect()->route('employes.index')->with('succes', 'Employé mis à jour avec succès.');
    }

    public function toggleActif(User $employe)
    {
        $employe->update(['actif' => ! $employe->actif]);

        return back()->with('succes', $employe->actif ? 'Employé réactivé.' : 'Employé désactivé.');
    }

    private function validerDonnees(Request $request, ?int $ignorerId = null): array
    {
        return $request->validate([
            'matricule' => ['required', 'string', Rule::unique('users', 'matricule')->ignore($ignorerId)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($ignorerId)],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'manager', 'employe'])],
            'department_id' => ['nullable', 'exists:departments,id'],
            'telephone' => ['nullable', 'string', 'max:30'],
        ]);
    }
}
