@extends('layouts.app')

@section('title_description')
<title>New Project - {{ config('app.name') }}</title>
@endsection

@section('content')

<new-project></new-project>

@endsection
