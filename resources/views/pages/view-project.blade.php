@extends('layouts.app')

@section('title_description')
<title>{{ $project->title }} - {{ config('app.name') }}</title>
@endsection

@section('content')

<view-project 
    :project="{{ $project }}" 
    :user="{{ $user }}" 
    :tab="{{ $tab }}" 
    :is_owner_seller="{{ $is_owner_seller }}" 
    :seller_complete="{{ $seller_complete }}" 
    ></view-project>

@endsection
