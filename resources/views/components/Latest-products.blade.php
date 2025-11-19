@if($products->count() > 0)
<div class="row">
  <div class="col-md-12">

              <div align="center"><div class="heading mt-1">New products</div></div>
              <div class="row pt-2 pb-2">

              @foreach ($products as $product)
              <div class="col-md-3 px-2 col-6 p-0 px-md-2 mb-3">
                <div class="card category w-100">
                  <div class="card-body">
                    <a href="/product/{{ $product->id }}/{{ Helper::makeSlug($product->short_name) }}" class="product-choice">
                    <div>

                      <div align="center" class="mb-3">
                
                @if(count($product->images) == 1 )
            <img class="product-thumbnail" src="{{ $product->images[0]->url }}" alt="Image for {{ $product->name }}" />
                @endif

                      </div>

                      </div>
                    <h4 class="product-list-name text-center mt-2">{{ $product->name }}</h4>
                    <h4 class="product-list-price text-center"><b>$ {{ Helper::formatPrice($product->price) }}</b></h4>
                    </a>

                  </div>
                </div>
              </div>
              @endforeach

              </div>
</div>
</div>
@endif