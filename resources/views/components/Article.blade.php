<div class="container pb-4">

@if($article->id !=4)
  <div class="text-center pt-2 pb-3">
    <a href="/blog">Blog</a> &#8594;
    <a href="/article-category/{{ $category->id }}/{{ Helper::makeSlug($category->name) }}">{{$category->name}}</a>
  </div>
@endif

  <div class="row pb-3">

    <div class="col-md-9 pr-md-0 pl-md-2 mx-auto">

      <div class="pt-2">
        <div class="card mb-3 px-md-4">
          <div class="card-body article-body px-md-4 px-4 pt-4 pb-2">

            <h1 class="article-heading">{{$article->title}}</h1>

            @if($article->published)
            <div class="text-center pb-0 mb-4 pt-1">
              <small class="author" title="{{ $article->created_at }}">{{ Helper::getTimeAgo($article->published) }}</small></div>
            @endif

            @auth
            @if (Auth::user()->account == 'Admin')
              @include('components.Article-status-bar')
            @endif
            @endauth

            @if($article->banner)
            <img src="{{ $article->banner }}" class="article-banner mb-2" alt="Image for {{ $article->title }}"/>
            @endif

            <div class="article-content mt-4 mb-3">{!! $article->content !!}</div>

            <div class="pt-3 pb-4 mt-4 mb-4 text-center">
            <div class="pb-4 mb-2" style="font-size:1.6rem;font-weight:800;">Separate human and bot visitors with Supalytic</div>
            <article-action></article-action>
            </div>

          </div>
        </div>

        @auth
            @if (Auth::user()->account == 'Admin')
              @include('components.Article-status-bar')
            @endif
            @endauth
            
      </div>

    </div>

  </div>

@include('components.Latest-articles')
</div>