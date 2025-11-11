<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Base CRUD Controller
 * Controller ini dapat di-extend untuk membuat CRUD operations
 * 
 * Cara penggunaan:
 * 1. Extend controller ini
 * 2. Set property: $model, $tableName, $viewPath, $routeName
 * 3. Override method jika diperlukan
 */
abstract class BaseCrudController extends Controller
{
    protected $model;
    protected $tableName;
    protected $viewPath;
    protected $routeName;
    protected $fillable = [];

    public function __construct()
    {
        // Middleware sudah di-handle di routes
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = DB::table($this->tableName)->get();
        $routeName = $this->routeName;
        return view($this->viewPath . '.index', compact('items', 'routeName'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view($this->viewPath . '.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->getValidationRules());
        
        $data = [];
        foreach ($this->fillable as $field) {
            if ($request->has($field) && $request->input($field) !== null) {
                $data[$field] = $request->input($field);
            }
        }
        
        // Tambahkan timestamps jika belum ada
        if (!isset($data['created_at'])) {
            $data['created_at'] = now();
        }
        if (!isset($data['updated_at'])) {
            $data['updated_at'] = now();
        }
        
        DB::table($this->tableName)->insert($data);
        
        return redirect()->route($this->routeName . '.index')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $item = DB::table($this->tableName)->where('id', $id)->first();
        
        if (!$item) {
            return redirect()->route($this->routeName . '.index')
                ->with('error', 'Data tidak ditemukan!');
        }
        
        return view($this->viewPath . '.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $item = DB::table($this->tableName)->where('id', $id)->first();
        
        if (!$item) {
            return redirect()->route($this->routeName . '.index')
                ->with('error', 'Data tidak ditemukan!');
        }
        
        return view($this->viewPath . '.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate($this->getValidationRules($id));
        
        $data = [];
        foreach ($this->fillable as $field) {
            if ($request->has($field) && $request->input($field) !== null) {
                $data[$field] = $request->input($field);
            }
        }
        
        // Tambahkan updated_at
        $data['updated_at'] = now();
        
        DB::table($this->tableName)
            ->where('id', $id)
            ->update($data);
        
        return redirect()->route($this->routeName . '.index')
            ->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $deleted = DB::table($this->tableName)->where('id', $id)->delete();
        
        if ($deleted) {
            return redirect()->route($this->routeName . '.index')
                ->with('success', 'Data berhasil dihapus!');
        }
        
        return redirect()->route($this->routeName . '.index')
            ->with('error', 'Gagal menghapus data!');
    }

    /**
     * Get validation rules
     * Override method ini di child class untuk custom validation
     */
    protected function getValidationRules($id = null)
    {
        $rules = [];
        foreach ($this->fillable as $field) {
            $rules[$field] = 'required';
        }
        return $rules;
    }
}

