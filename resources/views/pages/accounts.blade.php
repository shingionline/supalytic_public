@extends('layouts.app')

@section('title_description')
<title>Accounts - {{ config('app.name') }}</title>
@endsection

@section('content')
<accounts :total_balance="{{ $total_balance }}"></accounts>
@endsection
