<?php

namespace App\Http\Controllers;

class SiswaController extends BaseCrudController
{
    public function __construct()
    {
        parent::__construct();
        
        $this->tableName = 'siswa';
        $this->viewPath = 'crud.siswa';
        $this->routeName = 'siswa';
        $this->fillable = ['nis', 'nama', 'kelas', 'jenis_kelamin', 'alamat', 'no_telp'];
    }

    protected function getValidationRules($id = null)
    {
        $uniqueNis = $id ? "unique:siswa,nis,{$id}" : 'unique:siswa,nis';
        
        return [
            'nis' => ['required', 'string', 'max:255', $uniqueNis],
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|string|in:Laki-laki,Perempuan',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string|max:20',
        ];
    }
}

