<div class="row">
    <div class="col-md-12">

    @if($articles->count() == 0)
            <div class="text-center col">
            <div class="mb-3"><b>No articles yet</b></div>
            </div>

    @else

        <div class="row pt-2">
            @foreach($articles as $article)
            <div class="col-md-3 px-3 col-12 p-0 px-md-2 mb-3">

            <a href="/article/{{ $article->id }}/{{ Helper::makeSlug($article->title) }}" class="product-choice">
                <div class="card video w-100">
                    <div class="card-body">
                        
                            <div>

                                <div align="center" class="mb-2">

                                    @if($article->banner)
                                    <img class="article-thumbnail" src="{{ $article->banner }}" alt="Image for {{ $article->title }}">
                                    @endif

                                </div>

                            </div>
                            <h4 class="article-list-name text-center mt-0">{{ $article->title }}</h4>
                            <div align="center"><small class="date" title="{{ $article->published }}">{{ Helper::getTimeAgo($article->published) }}</small></div>
                        
                        <table width="100%" border="0" cellspacing="0" cellpadding="0">

                        </table>

                    </div>
                </div>
                </a>
                
            </div>
            @endforeach

        </div>
        @endif

    </div>
</div>