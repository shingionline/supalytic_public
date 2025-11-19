@extends('layouts.app')

@section('title_description')
<title>View Campaign - {{ config('app.name') }}</title>
@endsection

@section('content')

<view-campaign :campaign_id="{{ $campaign_id }}"></view-campaign>

@endsection
