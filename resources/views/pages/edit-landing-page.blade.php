@extends('layouts.app')

@section('title_description')
<title>Edit Landing Page - {{ config('app.name') }}</title>
@endsection

@section('content')

<edit-landing-page :lp="{{ $lp }}"></edit-landing-page>

@endsection
