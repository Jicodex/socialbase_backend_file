@extends('frontend.master')
@section('title', "Home")
@section('content')
    <section id="banner_area">
      <div class="container">
        <div class="row">
          <div class="col-lg-9">
            <div class="banner_content">
              <h4 class="ms-0">FREE TOOL</h4>
              <h1>
                Predict trends <span>before they explode</span> based on your
                social profile.
              </h1>
              <p>
                We analyze your profile and global cultural signals to show you
                which trends are about to explode—before the rest of the world
                finds out.
              </p>
              <form action="#" method="post">
                <div class="hero_search_input">
                  <input
                    type="text"
                    placeholder="Enter your Instagram or TikTok username"
                  />
                  <button type="submit">SHOW ME FUTURE TRENDS</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-12">
            <div class="hero_bottom_text text-center">
              <h4>
                AI will analyze your profile to build you a personalized Trend
                Radar.
              </h4>
              <p>No password required. We only analyze public data.</p>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection