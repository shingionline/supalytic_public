@extends('layouts.app')

@section('title_description')
<title>Campaign - {{ config('app.name') }}</title>
@endsection

@section('content')

<new-campaign :edit="{{ $edit }}" :campaign_id="{{ $campaign_id }}"></new-campaign>

@endsection
