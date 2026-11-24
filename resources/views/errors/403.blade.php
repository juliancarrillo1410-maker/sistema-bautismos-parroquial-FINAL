@extends('errors.layout')
@section('codigo', 'Error 403')
@section('titulo', 'Acceso no permitido')
@section('mensaje'){{ $exception->getMessage() ?: 'No tiene permiso para ver esta página.' }}@endsection
