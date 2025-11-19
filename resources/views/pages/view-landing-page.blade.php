@extends('layouts.app')

@section('title_description')
<title>{{ $lp->title }} - {{ config('app.name') }}</title>
@endsection

@section('content')

<view-landing-page 
    :lp="{{ $lp }}"></view-landing-page>

@endsection
