@extends('layouts.app')

@section('title_description')
<title>Transactions - {{ config('app.name') }}</title>
@endsection

@section('content')
<transactions :user="{{ $user }}" :headless="false"></transactions>
@endsection
