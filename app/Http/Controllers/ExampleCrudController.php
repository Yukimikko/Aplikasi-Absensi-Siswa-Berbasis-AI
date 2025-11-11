<?php

namespace App\Http\Controllers;

/**
 * Contoh CRUD Controller
 * 
 * File ini adalah contoh bagaimana menggunakan BaseCrudController
 * Setelah Anda mengirimkan struktur database, controller seperti ini akan dibuat
 * untuk setiap tabel yang memerlukan CRUD operations
 */
class ExampleCrudController extends BaseCrudController
{
    public function __construct()
    {
        parent::__construct();
        
        // Set properties sesuai dengan tabel database Anda
        // $this->tableName = 'nama_tabel';
        // $this->viewPath = 'crud.nama_tabel';
        // $this->routeName = 'nama_tabel';
        // $this->fillable = ['field1', 'field2', 'field3'];
    }

    /**
     * Override validation rules jika diperlukan
     */
    protected function getValidationRules($id = null)
    {
        return [
            // 'field1' => 'required|string|max:255',
            // 'field2' => 'required|email',
            // 'field3' => 'nullable|numeric',
        ];
    }
}

