@extends('layouts.app')

@section('title_description')
<title>Articles - {{ config('app.name') }}</title>
@endsection

@section('content')

<admin-articles :user="{{ auth()->user() }}"></admin-articles>

@endsection
