@extends('frontend.dashboard.master')
@section('title', 'Verify Your Email')
@section('content')
    <style>
        body {
            overflow: hidden;
        }

        .verify-box {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #ffffff;
            border-radius: 10px;
            padding: 10px !important;
        }

        .gfhfgb {
            display: flex;
            flex-wrap: wrap;
        }
    </style>
    <div class="main-dashboard-container">
       <!-- Overlay -->
        <div class="verify-overlay position-absolute top-0 start-0 w-100 d-flex flex-column justify-content-center align-items-center text-center"
            style="background: rgba(0, 0, 0, 0.842); z-index: 9999; padding: 2rem; height: 100vh;">

            <div class="verify-box p-5 rounded shadow-sm" style="max-width: 520px; width:100%;">
                <img src="https://cdn-icons-png.flaticon.com/512/912/912023.png" alt="Verify Email" width="80"
                    class="mb-3">
                <h2 class="mb-3 fw-bold " style="color: var(--primary_color);">Verify Your Email</h2>
                <p class="p_black mb-4">
                    To access the dashboard, please verify your email address first.
                </p>

                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success mb-3">
                        A new verification link has been sent to your email address.
                    </div>
                @endif

                <div class="d-flex justify-content-center gap-2 gfhfgb">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn_generate w-100 mb-2">Resend Verification Email</button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="social_username_btn_added active w-100">Logout</button>
                    </form>
                </div>

                <p class="mt-4 text-muted small">
                    Already verified? <a href="{{ route('dashboard') }}" class="p_black_link">Refresh Page</a>
                </p>
            </div>
        </div>

        <main class="dashboard-content">
            <div class="page_list_name_top">
                <ul>
                    <li><a href="#" class="pre_page">home/</a></li>
                    <li><a href="#" class="active_page">dashboard</a></li>
                </ul>
            </div>
            <header class="dashboard-header">
                <h1 class="main-title mb-0">Dashboard</h1>
                <div class="header-actions d-flex gap-2">
                    <div class="added_success_profile active">
                        <img src="{{asset('assets/front/')}}/img/profile.png" alt="profile">
                    </div>
                    <div class="added_success_profile">
                        <img src="{{asset('assets/front/')}}/img/profile.png" alt="profile">
                    </div>
                    <div class="added_success_profile">
                        <img src="{{asset('assets/front/')}}/img/profile.png" alt="profile">
                    </div>
                    
                    <div class="add_account_area">
  <button id="add_account_button">
    <img src="{{asset('assets/front/')}}/img/icons/add.svg" alt="icon">
  </button>
  <div class="add_account_button_list">
    <a href="#" class="add_button_for_account">
      <i class="fa fa-instagram" aria-hidden="true"></i>
      <div>Add Instagram</div>
    </a>
    <a href="#" class="add_button_for_account">
      <i class="fa fa-facebook" aria-hidden="true"></i>
      <div>Add Facebook</div>
    </a>
  </div>
</div>

<script>
  const addButton = document.getElementById('add_account_button');
  const addList = document.querySelector('.add_account_button_list');

  addButton.addEventListener('click', function(event) {
    event.stopPropagation(); // Prevent click from bubbling
    addList.style.display = addList.style.display === 'flex' ? 'none' : 'flex';
  });

  // Click outside to close
  document.addEventListener('click', function() {
    addList.style.display = 'none';
  });

  // Prevent closing when clicking inside the list
  addList.addEventListener('click', function(event) {
    event.stopPropagation();
  });
</script>
                </div>
            </header>

            <div class="d-flex gap-2 mb-4">
                <section class="profile-info">
                    <a href="#" class="social_username_btn_added active"><i class="fa fa-instagram me-2" aria-hidden="true"></i> profile
                        username</a>
                </section>
                <section class="profile-info">
                    <a href="#" class="social_username_btn"><img src="{{asset('assets/front/')}}/img/icons/tiktok.svg" alt="icon">TIKTOK</a>
                </section>
            </div>

            <section class="trend-cards row">
                <div class="col-xl-4 col-lg-6 col-md-12 mb-4">
                    <div class="trend-card">
                        <p class="card-title">
                            <img class="me-1" src="{{asset('assets/front/')}}/img/icons/arrow_top_right.svg" alt="icon">Trends growth
                        </p>
                        <h3 class="card-trend">Retro Aesthetic</h3>
                        <p class="card-stats"><span>+15% </span>in a week</p>
                        <p class="card-description">Perfect for your niche</p>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-6 col-md-12 mb-4">
                    <div class="trend-card">
                        <p class="card-title">
                            <img class="me-1" src="{{asset('assets/front/')}}/img/icons/arrow_top_right.svg" alt="icon">Stable Trends
                        </p>
                        <h3 class="card-trend">GRWM Minimal</h3>
                        <p class="card-stats"><span>+12%</span></p>
                        <p class="card-description">Good for constant contents</p>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-6 col-md-12 mb-4">
                    <div class="trend-card">
                        <p class="card-title">
                            <img class="me-1" src="{{asset('assets/front/')}}/img/icons/arrow_top_right.svg" alt="icon">Future Trends
                        </p>
                        <h3 class="card-trend">Flash Transition</h3>
                        <p class="card-stats"><span>+12%</span></p>
                        <p class="card-description">
                            Previsto in forte ascesa nei prossimi 3 giorni
                        </p>
                    </div>
                </div>
            </section>

            <section class="editorial-plan">
                <h2 class="section-title">Editorial</h2>
                <p class="section-subtitle">
                    Select the parameters and then generate your editorial plan:
                </p>

                <div class="input_select-buttons">
                    <button class="btn input_select-btn active " data-trend-type="TREND_GROWTH" onclick="selectTrend(this)">
                        TRENDS GROWTH
                    </button>
                    <button class="btn input_select-btn" data-trend-type="STABLE_TREND" onclick="selectTrend(this)">
                        STABLE TRENDS
                    </button>
                    <button class="btn input_select-btn alert_tag dis_this" data-message="This will not work on your free plan" data-trend-type="FUTURE_TREND" onclick="selectTrend(this)">
                        FUTURE TRENDS <i class="fa fa-lock ms-2" aria-hidden="true"></i>
                    <span class="tooltip" style="opacity: 0; pointer-events: none; bottom: 120%; left: 50%; transform: translateX(-50%);">This will not work on your free plan</span></button>

                    <div class="action-buttons">
                        <button class="btn btn_generate"><i class="fa fa-plus-circle me-1" aria-hidden="true"></i>
                            GENERATE</button>
                        <button class="btn btn-generate">
                            <i class="fa fa-download me-1" aria-hidden="true"></i> PDF
                            DOWNLOAD
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="editorial-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Trend</th>
                                <th>Content</th>
                                <th>Hashtag</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>01/01/26</td>
                                <td>/Retro Aesthetic</td>
                                <td><a href="#" class="copy-link">Copy</a></td>
                                <td>#trend #retro #fyp #looks</td>
                            </tr>
                            <tr>
                                <td>02/01/26</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>02/01/26</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="table-pagination">
                    <button class="page-btn disabled">Prev</button>

                    <button class="page-btn active">1</button>
                    <button class="page-btn">2</button>
                    <button class="page-btn">3</button>

                    <button class="page-btn">Next</button>
                </div>
            </section>
        </main>
    </div>
    <!-- JS -->
    <script src="{{ asset('assets/front/js/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/script.js') }}"></script>

@endsection
