@extends('layouts.app')

@section('title_description')
<title>Edit Project - {{ config('app.name') }}</title>
@endsection

@section('content')

<edit-project :project="{{ $project }}"></edit-project>

@endsection
