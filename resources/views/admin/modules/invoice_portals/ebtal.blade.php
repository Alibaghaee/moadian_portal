@extends('admin.layouts.dashboard')

@section('title', get_page_title())

@section('middle')
    <invoice-portal-ebtal
        :invoice="{{json_encode($invoice)}}"

    ></invoice-portal-ebtal>

@endsection
