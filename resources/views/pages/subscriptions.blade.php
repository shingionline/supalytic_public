@extends('layouts.app')

@section('title_description')
<title>Subscriptions - {{ config('app.name') }}</title>
@endsection

@section('content')

<subscriptions :days_left="{{ $days_left }}"></subscriptions>

@endsection
