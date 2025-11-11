<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsensiController extends BaseCrudController
{
    public function __construct()
    {
        parent::__construct();
        
        $this->tableName = 'absensi';
        $this->viewPath = 'crud.absensi';
        $this->routeName = 'absensi';
        $this->fillable = ['siswa_id', 'tanggal', 'status', 'keterangan'];
    }

    protected function getValidationRules($id = null)
    {
        $rules = [
            'siswa_id' => 'required|exists:siswa,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,tidak_hadir,izin,sakit',
            'keterangan' => 'nullable|string',
        ];
        
        // Validasi unique: satu siswa hanya bisa absen sekali per hari
        if ($id) {
            $rules['siswa_id'] .= '|unique:absensi,siswa_id,' . $id . ',id,tanggal,' . request('tanggal');
        } else {
            $rules['siswa_id'] .= '|unique:absensi,siswa_id,NULL,id,tanggal,' . request('tanggal');
        }
        
        return $rules;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = DB::table('absensi')
            ->join('siswa', 'absensi.siswa_id', '=', 'siswa.id')
            ->select('absensi.*', 'siswa.nama as siswa_nama', 'siswa.nis', 'siswa.kelas')
            ->orderBy('absensi.tanggal', 'desc')
            ->orderBy('siswa.nama', 'asc')
            ->get();
        
        $routeName = $this->routeName;
        return view($this->viewPath . '.index', compact('items', 'routeName'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswaList = DB::table('siswa')->orderBy('nama')->get();
        return view($this->viewPath . '.create', compact('siswaList'));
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
        
        $siswaList = DB::table('siswa')->orderBy('nama')->get();
        return view($this->viewPath . '.edit', compact('item', 'siswaList'));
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
}

