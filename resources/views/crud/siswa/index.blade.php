@extends('crud.index')

@section('crud-title', 'Data Siswa')
@section('create-route', route('siswa.create'))
@section('index-route', route('siswa.index'))

@section('table-headers')
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">ID</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">NIS</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Nama</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Kelas</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Jenis Kelamin</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">No. Telp</th>
@endsection

