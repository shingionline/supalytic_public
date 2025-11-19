@extends('layouts.app')

@section('title_description')
<title>Edit Advert - {{ config('app.name') }}</title>
@endsection

@section('content')

<edit-advert :advert="{{ $advert }}"></edit-advert>

@endsection
