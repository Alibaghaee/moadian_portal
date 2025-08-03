@extends('admin.layouts.dashboard')

@section('title', get_page_title())

@section('middle')
    <invoice-portal-create
        :moadianuserlist="{{json_encode($moadianuserlist)}}"
        :intylist="{{json_encode($intyList)}}"
        :ftlist="{{json_encode($ftlist)}}"
        :patternlist="{{json_encode($patternList)}}"
        :subjectlist="{{json_encode($subjectList)}}"
        :customerlist="{{json_encode($customerList)}}"
        :settlementmethodlist="{{json_encode($settlementMethodList)}}"
        :productportallist="{{json_encode($productPortalList)}}"
        :vralist="{{json_encode($vralist)}}"
        simple_xlsx_url="{{asset('simples/inoicePortalBodySimple.xlsx')}}"

    ></invoice-portal-create>

@endsection
