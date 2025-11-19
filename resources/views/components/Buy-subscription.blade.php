<div class="container">
    <div class="row justify-content-center">
      <div class="col">
        <div class="row pb-3">
          <div class="col">
            <h5>New Subscription</h5>
            <p class="mb-0">{{ $product->name }} &bull; Monitor {{ $product->sites }} sites</p>
        </div>
        <div class="col text-right">
            <p class="mb-0 pt-4"><a href="/subscriptions"><i class="fa-solid fa-arrow-left mr-2"></i>Go back</a></p>
        </div>
        </div>

        <subscription-payment :product="{{ $product }}" :cards="{{ $cards }}"></subscription-payment>

      </div>
    </div>
  </div>