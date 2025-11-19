@extends('layouts.app')

@section('title_description')
<title>Agent - {{ config('app.name') }}</title>
@endsection

@section('content')       

<agent :agent="{{$agent}}"></agent>
@endsection
