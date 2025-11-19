@extends('layouts.app')

@section('title_description')
<title>Complete Profile - {{ config('app.name') }}</title>
@endsection

@section('content')

<div class="container">
<div class="alert alert-success text-center mb-3">
Please complete your profile then you can view applications
</div>
<div class="text-center"><a href="/profile" class="btn btn-success">Complete profile</a></div>
</div>

@endsection
