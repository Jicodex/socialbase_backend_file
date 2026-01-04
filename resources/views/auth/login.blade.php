@extends('frontend.master')
@section('title', "Login")
@section('content')
    <section id="banner_area">
    <div class="container pb-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="banner_content">
                    <h4 class="mb-3">LOGIN</h4>

                    {{-- Laravel Login Form --}}
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        {{-- Email or Username --}}
                        <div class="hero_search_input_login">
                            <input 
                                type="text" 
                                name="email" 
                                value="{{ old('email') }}" 
                                placeholder="Enter your Mail or Username" 
                                class="form-control @error('email') is-invalid @enderror"
                            >
                            @error('email')
                                <span class="text-danger" style="font-size: 14px;">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="hero_search_input_login mt-3">
                            <input 
                                type="password" 
                                name="password" 
                                placeholder="Enter Your Password" 
                                class="form-control @error('password') is-invalid @enderror"
                            >
                            @error('password')
                                <span class="text-danger" style="font-size: 14px;">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <div class="hero_search_input_login mt-3 text-end">
                            <button type="submit" class="px-5 btn btn-primary">LOG IN</button>
                        </div>

                        {{-- Register Link --}}
                        <div class="hero_search_input_login_register hero_search_input_login mt-3 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <p class="mb-0">Do you have an account?</p>
                                <a href="{{ route('register') }}" class="text-center align-self-center d-flex" style="font-size: 15px; width: unset;">SIGN UP</a>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection