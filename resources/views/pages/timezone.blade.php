@extends('layouts.app')

@section('title_description')
<title>Choose Timezone - {{ config('app.name') }}</title>
@endsection

@section('content')

<timezone :user="{{ $user }}" redirect="{{ $redirect }}"></timezone>

@endsection
