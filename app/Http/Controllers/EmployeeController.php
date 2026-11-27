<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pageTitle = 'Employee List';

        // RAW SQL QUERY
        $employees = DB::select('
            SELECT *,
                employees.id AS employee_id,
                positions.name AS position_name
            FROM employees
            LEFT JOIN positions
                ON employees.position_id = positions.id
        ');

        return view('employee.index', [
            'pageTitle' => $pageTitle,
            'employees' => $employees
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pageTitle = 'Create Employee';

        // RAW SQL QUERY
        $positions = DB::select('SELECT * FROM positions');

        return view('employee.create', compact('pageTitle', 'positions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Custom validation messages
        $messages = [
            'required' => ':Attribute harus diisi.',
            'email' => 'Isi :attribute dengan format yang benar.',
            'email.unique' => 'Email sudah terdaftar. Gunakan email lain.',
            'numeric' => 'Isi :attribute dengan angka.',
            'position.exists' => 'Position yang dipilih tidak valid.'
        ];

        // Validation rules
        $validator = Validator::make($request->all(), [
            'firstName' => 'required',
            'lastName' => 'required',
            'email' => 'required|email|unique:employees,email',
            'age' => 'required|numeric',
            'position' => 'required|exists:positions,id'
        ], $messages);

        // Check validation
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // INSERT QUERY
        DB::table('employees')->insert([
            'firstname' => $request->firstName,
            'lastname' => $request->lastName,
            'email' => $request->email,
            'age' => $request->age,
            'position_id' => $request->position,
        ]);

        // Redirect to Employee List
        return redirect()->route('employees.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pageTitle = 'Employee Detail';

        // RAW SQL QUERY
        $employee = DB::selectOne('
            SELECT employees.*,
                positions.name AS position_name
            FROM employees
            LEFT JOIN positions
                ON employees.position_id = positions.id
            WHERE employees.id = ?
        ', [$id]);

        // Check employee data
        if (!$employee) {
            abort(404);
        }

        return view('employee.show', compact('pageTitle', 'employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pageTitle = 'Edit Employee';

        // Get employee data
        $employee = DB::table('employees')
            ->where('id', $id)
            ->first();

        // Check employee data
        if (!$employee) {
            abort(404);
        }

        // Get position data
        $positions = DB::select('SELECT * FROM positions');

        return view('employee.edit', compact(
            'pageTitle',
            'employee',
            'positions'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Custom validation messages
        $messages = [
            'required' => ':Attribute harus diisi.',
            'email' => 'Isi :attribute dengan format yang benar.',
            'email.unique' => 'Email sudah digunakan oleh employee lain.',
            'numeric' => 'Isi :attribute dengan angka.',
            'position.exists' => 'Position yang dipilih tidak valid.'
        ];

        // Validation rules
        $validator = Validator::make($request->all(), [
            'firstName' => 'required',
            'lastName' => 'required',
            'email' => 'required|email|unique:employees,email,' . $id,
            'age' => 'required|numeric',
            'position' => 'required|exists:positions,id'
        ], $messages);

        // Check validation
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // UPDATE QUERY
        DB::table('employees')
            ->where('id', $id)
            ->update([
                'firstname' => $request->firstName,
                'lastname' => $request->lastName,
                'email' => $request->email,
                'age' => $request->age,
                'position_id' => $request->position,
            ]);

        // Redirect to Employee List
        return redirect()->route('employees.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // QUERY BUILDER
        DB::table('employees')
            ->where('id', $id)
            ->delete();

        return redirect()->route('employees.index');
    }
}
