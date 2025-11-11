@extends('crud.index')

@section('crud-title', 'Data Absensi')
@section('create-route', route('absensi.create'))
@section('index-route', route('absensi.index'))

@section('table-headers')
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">ID</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">NIS</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Nama Siswa</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Kelas</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Tanggal</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Status</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Keterangan</th>
@endsection


