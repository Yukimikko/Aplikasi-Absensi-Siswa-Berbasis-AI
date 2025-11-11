<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;

class UserController extends BaseCrudController
{
    public function __construct()
    {
        parent::__construct();
        
        $this->tableName = 'users';
        $this->viewPath = 'crud.user';
        $this->routeName = 'user';
        $this->fillable = ['nama', 'email', 'password', 'level'];
    }

    protected function getValidationRules($id = null)
    {
        $uniqueEmail = $id ? "unique:users,email,{$id}" : 'unique:users,email';
        
        $rules = [
            'nama' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', $uniqueEmail],
            'level' => 'required|in:admin,user',
        ];
        
        // Password hanya required saat create, optional saat update
        if (!$id) {
            $rules['password'] = 'required|string|min:8|confirmed';
        } else {
            $rules['password'] = 'nullable|string|min:8|confirmed';
        }
        
        return $rules;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate($this->getValidationRules());
        
        $data = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'level' => $validated['level'],
            'created_at' => now(),
            'updated_at' => now(),
        ];
        
        \Illuminate\Support\Facades\DB::table($this->tableName)->insert($data);
        
        return redirect()->route($this->routeName . '.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(\Illuminate\Http\Request $request, $id)
    {
        $validated = $request->validate($this->getValidationRules($id));
        
        $data = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'level' => $validated['level'],
            'updated_at' => now(),
        ];
        
        // Update password hanya jika diisi
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }
        
        \Illuminate\Support\Facades\DB::table($this->tableName)
            ->where('id', $id)
            ->update($data);
        
        return redirect()->route($this->routeName . '.index')
            ->with('success', 'User berhasil diupdate!');
    }
}

