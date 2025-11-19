@extends('layouts.app')

@section('title_description')
<title>Edit Article - {{ config('app.name') }}</title>
@endsection

@section('content')       

<edit-article article_id="{{ $id }}"></edit-article>

@endsection
