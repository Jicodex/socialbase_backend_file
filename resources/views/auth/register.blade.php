@extends('frontend.master')
@section('title', 'Register')
@section('content')
    <section id="banner_area">
  <div class="container pb-5">
    <div class="row">
      <div class="col-lg-8">
        <div class="banner_content">

          <h4 class="mb-3">Create an account here</h4>

          

          <form action="{{ route('register') }}" method="POST">
            @csrf

            {{-- Name / Username --}}
            <div class="hero_search_input_login">
              <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter your Username"
                required
              />
              @error('name')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>

            {{-- Email --}}
            <div class="hero_search_input_login mt-3">
              <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter Your Email"
                required
              />
              @error('email')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>

            {{-- Password --}}
            <div class="hero_search_input_login mt-3">
              <input
                type="password"
                name="password"
                placeholder="Enter Your Password"
                required
              />
              @error('password')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="hero_search_input_login mt-3">
              <input
                type="password"
                name="password_confirmation"
                placeholder="Confirm Your Password"
                required
              />
            </div>

            {{-- Submit --}}
            <div class="hero_search_input_login mt-3 text-end">
              <button type="submit" class="px-5">Register</button>
            </div>

            {{-- Login Link --}}
            <div class="hero_search_input_login_register hero_search_input_login mt-3 text-end">
              <div class="d-flex justify-content-end gap-2">
                <p class="mb-0">If you already have an account, please</p>
                <a
                  href="{{ route('login') }}"
                  class="text-center align-self-center d-flex"
                  style="font-size: 15px; width:auto;"
                >
                  LOGIN
                </a>
              </div>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>
</section>

@endsection