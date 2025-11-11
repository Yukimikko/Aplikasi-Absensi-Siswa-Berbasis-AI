@extends('crud.index')

@section('crud-title', 'Data User')
@section('create-route', route('user.create'))
@section('index-route', route('user.index'))

@section('table-headers')
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">ID</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Nama</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Email</th>
    <th style="padding: 1rem; text-align: left; color: #333; font-weight: 600;">Level</th>
@endsection


