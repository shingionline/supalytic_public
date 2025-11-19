@extends('layouts.app')

@section('title_description')
<title>Verify Email - {{ config('app.name') }}</title>
@endsection

@section('content')

<verify-email :user="{{ $user }}"></verifi-email>

@endsection
