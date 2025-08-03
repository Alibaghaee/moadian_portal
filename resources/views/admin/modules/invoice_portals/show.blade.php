@extends('admin.layouts.dashboard')

@section('title', get_page_title())

@section('middle')
    <invoice-portal-show
        :invoice="{{json_encode($invoice_portal)}}"

    ></invoice-portal-show>

@endsection
