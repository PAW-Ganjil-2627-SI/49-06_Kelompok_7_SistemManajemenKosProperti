<?php

namespace App\Http\Controllers;  

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::all();

        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'posisi' => 'required|max:100',
            'area' => 'required|max:100',
            'detail' => 'required|max:255',
        ]);

        Staff::create($request->only([
            'nama', 'posisi', 'area', 'detail'
        ]));

        return redirect()->route('staff.index')
            ->with('success', 'Data staff berhasil ditambahkan!');
    }

    public function edit(Staff $staff)
    {
        return view('staff.edit', compact('staff')); 
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'posisi' => 'required|max:100',
            'area' => 'required|max:100',
            'detail' => 'required|max:255',
        ]);

        $staff->update($request->only([
            'nama', 'posisi', 'area', 'detail'
        ]));

        return redirect()->route('staff.index')
            ->with('success', 'Data staff berhasil diperbarui!');
    }

    public function destroy(Staff $staff) 
    {
        $staff->delete();

        return redirect()->route('staff.index')
            ->with('success', 'Data staff berhasil dihapus!');
    }
}