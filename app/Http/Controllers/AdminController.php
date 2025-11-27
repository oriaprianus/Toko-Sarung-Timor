<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
  /**
   * Display a listing of the admins.
   */
  public function index()
  {
    $admins = Admin::all();
    return view('admin.index', compact('admins'));
  }

  /**
   * Show the form for creating a new admin.
   */
  public function create()
  {
    return view('admin.create');
  }

  /**
   * Store a newly created admin in storage.
   */
  public function store(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email|unique:admins,email',
      'password' => 'required|string|min:6|confirmed',
    ]);

    $validated['password'] = bcrypt($validated['password']);

    Admin::create($validated);

    return redirect()->route('admin.index')->with('success', 'Admin berhasil ditambahkan.');
  }

  /**
   * Display the specified admin.
   */
  public function show(Admin $admin)
  {
    return view('admin.show', compact('admin'));
  }

  /**
   * Show the form for editing the specified admin.
   */
  public function edit(Admin $admin)
  {
    return view('admin.edit', compact('admin'));
  }

  /**
   * Update the specified admin in storage.
   */
  public function update(Request $request, Admin $admin)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email|unique:admins,email,' . $admin->id,
      'password' => 'nullable|string|min:6|confirmed',
    ]);

    if (!empty($validated['password'])) {
      $validated['password'] = bcrypt($validated['password']);
    } else {
      unset($validated['password']);
    }

    $admin->update($validated);

    return redirect()->route('admin.index')->with('success', 'Admin berhasil diperbarui.');
  }

  /**
   * Remove the specified admin from storage.
   */
  public function destroy(Admin $admin)
  {
    $admin->delete();

    return redirect()->route('admin.index')->with('success', 'Admin berhasil dihapus.');
  }
}
