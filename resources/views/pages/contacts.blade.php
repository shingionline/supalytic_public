@extends('layouts.app')

@section('title_description')
<title>Contacts - {{ config('app.name') }}</title>
@endsection

@section('content')

<contacts search_term="{{ $search_term }}"></contacts>

@endsection
