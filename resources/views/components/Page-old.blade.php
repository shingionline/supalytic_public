<div class="container pb-4">

<!-- welcome -->
<div class="row">
    <div class="col-md-12 py-md-2 py-2">

        <div class="row pt-md-3 pt-0 mb-2 h-100">

            <div class="col-md-6 col-12 my-auto text-center">
                <div class="home_intro">Stop Wasting Your Advertising Budget</div>
                <div class="mt-3" style="font-size:1.1rem;">Get a live feed of your website visitors</div>
                <div class="mt-4 pt-2 pb-4 mb-4">

                    <div class="col-md-10 mx-auto">
                        <div class="row">
                            <div class="col text-right pb-md-0 pb-4">
                                <a href="/register" class="btn btn-success signup">Start free trial</a>
                            </div>
                            <div class="col text-left pb-md-0 pb-4">
                                <a href="/demo" class="btn btn-danger signup">See live demo</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-md-6 col-12 text-center">
                <img src="/images/web.svg" style="width:60%">
            </div>

        </div>

    </div>
</div>

<!-- logos -->
<div class="row">
    <div class="col text-center py-4"><img src="/images/logos/microsoft.svg" class="featured_logo"></div>
    <div class="col text-center py-4"><img src="/images/logos/canva.svg" class="featured_logo"></div>
    <div class="col text-center py-4"><img src="/images/logos/amazon.svg" class="featured_logo"></div>
    <div class="col text-center py-4"><img src="/images/logos/footlocker.svg" class="featured_logo"></div>
    <div class="col text-center py-4"><img src="/images/logos/vimeo.svg" class="featured_logo"></div>
</div>

<!-- intro -->
<div class="homepage_heading mt-4 pt-4 pb-4 mb-3 px-3">Your analytics are lying</div>
<div class="row">
  <div class="col">
        <div class="card home">
            <div class="card-body text-center py-4" style="font-size:1.1rem;padding: 2rem 0 !important;">
                <div class="col-md-8 mx-auto">
                <div>Most analytics and ad platforms show you numbers — not people. Those numbers often include bots, scrapers, crawlers, and random traffic from overseas.</div>
                <div class="mt-3">Are your Google and Facebook ads sending you real or fake visitors? Which city and country is the last person who visited your website in? Which pages did they visit? Did they use a desktop or mobile browser? What's their IP address?</div>
                <div class="mt-3">Your marketing budget is being wasted because you don't know if your clicks and conversions are real.</div>
                <div class="mt-3"><b>You need Supalytic.</b></div>
              </div>
            </div>
        </div>
  </div>
</div>

<div class="text-center mt-4"><img src="/images/supalytic-icon.svg" width="50"></div>
<div class="homepage_heading mt-2 pt-4 pb-4 mb-3 px-3">What is Supalytic</div>
<div class="row">
  <div class="col">
        <div class="card home">
            <div class="card-body text-center py-4" style="font-size:1.1rem;padding: 2rem 0 !important;">
                <div class="col-md-8 mx-auto">
                  <div>Supalytic is a real-time web analytics platform which separates people from bot visitors — instantly. It doesn't just count visits, it shows you who the visitor is in a clean and simple dashboard.</div>
<div class="mt-3">Quickly see the traffic source, page visited, IP address, browser, country, and city of every visitor the moment they land on your website. No more guesswork. No more inflated numbers. Just clear, actionable insight into real user behavior.</div>
                  <div class="mt-3"><b>This is the best way to see who's on your website.

</b></div>
                </div>
            </div>
        </div>
  </div>
</div>

<!-- 
<div class="mt-4 pt-4 pb-4 d-none d-md-table"><img class="rounded w-100 shadow-lg" src="/images/supalytic-screenshot-v2.png"></div>
<div class="mt-4 pt-4 pb-4 d-md-none"><img class="rounded w-100 shadow-lg" src="/images/supalytic-screenshot-v4-mobile.png"></div> 
-->

<!-- benefits -->
<div class="text-center mt-4 pt-3"><img src="/images/supalytic-icon.svg" width="50"></div>
<div class="homepage_heading pt-4 mt-3 pb-4 px-3">Benefits of using Supalytic</div>

<div class="row">
  <div class="col-md-12">
    <div class="row pt-4">
    @foreach ($benefits as $benefit)
      <div class="col-md-3 col-12 px-3 p-0 px-md-2 mb-3 d-flex align-items-stretch">
        <div class="card home w-100">
          <div class="card-body h-100 text-center">
              <i class="{{ $benefit->icon }} fa-2x"></i>
            <div class="mt-2" style="font-size:1rem;font-weight:bold;">{{ $benefit->name }}</div>
            <div class="mt-2" style="font-size:0.9rem;">{{ $benefit->description }}</div>
          </div>
        </div>
      </div>
      @endforeach
    </div>    
  </div>
</div>

<!-- pricing -->
<div class="text-center">
<div class="mt-4"><img src="/images/supalytic-icon.svg" width="50"></div>
<div class="homepage_heading mt-2 pt-4 pb-4 px-3">Pricing</div>
<div class="pricing-trial">You can try any plan <b>free</b> for <b>30 days</b></div>

<div class="row">
@foreach ($products as $product)
<div class="col-md-4 mb-4">
    <div class="pricing-card h-100">
    <div class="pricing-card-header py-3">{{ $product->name }}</div>
    <div class="card-body pb-4">
        <div class="pricing-price">${{$product->price}}<span class="pricing-text-muted">/month</span></div>
        <div class="pricing-monitor">Monitor {{ $product->sites }} {{ $product->sites == 1 ? 'website' : 'websites' }}</div>
        <a href="/register" class="btn btn-success px-4 start">Start free trial</a>
    </div>
    </div>
</div>
@endforeach

</div>

</div>

<!-- faq -->
<div class="text-center mt-4"><img src="/images/supalytic-icon.svg" width="50"></div>
<div class="homepage_heading mt-2 pt-4 pb-4 px-3">Frequently Asked Questions</div>

<div class="accordion pb-4 pt-4" id="accordionExample">

@foreach ($questions as $question)
<div class="accordion-item">
    <h2 class="accordion-header" id="heading_{{ $question->id }}">
      <button
        class="accordion-button collapsed"
        type="button"
        data-mdb-toggle="collapse"
        data-mdb-target="#collapse_{{ $question->id }}"
        aria-expanded="false"
        aria-controls="collapse_{{ $question->id }}">{{ $question->question }}</button>
    </h2>
    <div id="collapse_{{ $question->id }}" class="accordion-collapse collapse" aria-labelledby="heading_{{ $question->id }}">
      <div class="accordion-body">{{ $question->answer }}</div>
    </div>
  </div>
@endforeach
</div>

<!-- start project -->
<div class="mt-4 pt-2 pb-4 mb-4">
<div class="col-md-10 mx-auto">
<div class="row">
<div class="col text-right pb-md-0 pb-4">
  <a href="/websites" class="btn btn-success signup">Go to websites</a>
</div>
<div class="col text-left pb-md-0 pb-4">
  <a href="/demo" class="btn btn-danger signup">See live demo</a>
</div>
</div>
</div>

</div>
</div>