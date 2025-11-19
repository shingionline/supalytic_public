<div class="row">
  <div class="col-md-12">

    <div class="row mt-2">

      @foreach ($categories as $category)

      <div class="col-md-3 col-12 px-3 p-0 px-md-2 mb-3">

        <a href="/article-category/{{ $category->id }}/{{ Helper::makeSlug($category->name) }}" class="category-choice">
          <div class="card video w-100">
            <div class="card-body">
              <!-- <div class="text-center"><i class="fa-solid fa-{{ $category->icon }} fa-2x"></i></div> -->
              <h4 class="category-name text-center">{{ $category->name }}</h4>
            </div>
          </div>
        </a>

      </div>

      @endforeach

    </div>

  </div>
</div>