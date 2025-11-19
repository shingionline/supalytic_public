@extends('layouts.app')

@section('title_description')
<title>Security Check - {{ config('app.name') }}</title>
@endsection

@section('content')

<security-page></security-page>

@endsection
