@extends('admin.layouts.dashboard')

@section('title', get_page_title())

@section('middle')
    <invoice-portal-sales-return
        :invoice="{{json_encode($invoice)}}"
        :moadianuserlist="{{json_encode($moadianuserlist)}}"
        :intylist="{{json_encode($intyList)}}"
        :patternlist="{{json_encode($patternList)}}"
        :subjectlist="{{json_encode($subjectList)}}"
        :customerlist="{{json_encode($customerList)}}"
        :settlementmethodlist="{{json_encode($settlementMethodList)}}"
        :productportallist="{{json_encode($productPortalList)}}"
        :vralist="{{json_encode($vralist)}}"

    ></invoice-portal-sales-return>

@endsection
