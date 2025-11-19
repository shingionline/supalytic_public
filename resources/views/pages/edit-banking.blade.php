@extends('layouts.app')

@section('title_description')
<title>Edit Banking Details - {{ config('app.name') }}</title>
@endsection

@section('content')
<edit-banking :user="{{ $user }}"></edit-banking>
@endsection
