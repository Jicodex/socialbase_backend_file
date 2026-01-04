@extends('frontend.dashboard.master')
@section('title', 'Dashboard')
@section('content')
    <div class="page_list_name_top">
        <ul>
            <li><a href="#" class="pre_page">home/</a></li>
            <li><a href="#" class="active_page">dashboard</a></li>
        </ul>
    </div>

    <!-- ================= HEADER ================= -->
    <header class="dashboard-header">
        <h1 class="main-title mb-0">Dashboard</h1>

        <div class="header-actions d-flex gap-2">

            {{-- Instagram --}}
            @foreach ($instagramAccounts as $account)
                <div class="added_success_profile
                {{ $activeAccountType === 'instagram' && $account->id == $activeAccountId ? 'active' : '' }}"
                    data-account-id="{{ $account->id }}" data-account-type="instagram" role="button">
                    <img src="{{ $account->profile_image_url }}">
                </div>
            @endforeach

            {{-- Facebook Pages --}}
            @foreach ($facebookPages as $page)
                <div class="added_success_profile
                {{ $activeAccountType === 'facebook' && $page->id == $activeAccountId ? 'active' : '' }}"
                    data-account-id="{{ $page->id }}" data-account-type="facebook" role="button">
                    <img src="{{ $page->profile_image_url }}">
                </div>
            @endforeach

            @if ($instagramAccounts->isEmpty() && $facebookPages->isEmpty())
                <div class="added_success_profile active no_account">
                    <img src="{{ asset('assets/front/img/profile.png') }}">
                </div>
            @endif

            <!-- ADD ACCOUNT -->
            <div class="add_account_area">
                <button type="button" id="add_account_button">
                    <img src="{{ asset('assets/front/img/icons/add.svg') }}" alt="icon">
                </button>

                <div class="add_account_button_list">

                    <button type="button" onclick="window.location.href='{{ url('/instagram/connect') }}'"
                        class="add_button_for_account">
                        <i class="fa fa-instagram"></i>
                        <div>Add Instagram</div>
                    </button>

                    <button type="button" onclick="window.location.href='{{ route('facebook.pages.connect') }}'"
                        class="add_button_for_account">
                        <i class="fa fa-facebook"></i>
                        <div>Add Facebook Page</div>
                    </button>

                </div>
                @if (session('show_page_select_popup'))
                    <div id="pageSelectModal"
                        style="
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.6);
    display:flex;
    align-items:center;
    justify-content:center;
    z-index:9999;
">
                        <div style="background:#fff; padding:20px; border-radius:8px; width:400px;">
                            <h3>Select Facebook Pages</h3>

                        </div>
                    </div>
                @endif
            </div>

        </div>
    </header>
    <!-- Trend Cards -->
    <section class="trend-cards row">

        <div class="col-xl-4 col-lg-6 col-md-12 mb-4">
            <div class="trend-card">
                <p class="card-title">
                    <img class="me-1" src="{{ asset('assets/front/img/icons/arrow_top_right.svg') }}" alt="icon">
                    Trends growth
                </p>
                <h3 class="card-trend">Retro Aesthetic</h3>
                <p class="card-stats"><span>+15%</span> in a week</p>
                <p class="card-description">Perfect for your niche</p>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-12 mb-4">
            <div class="trend-card">
                <p class="card-title">
                    <img class="me-1" src="{{ asset('assets/front/img/icons/arrow_top_right.svg') }}" alt="icon">
                    Stable Trends
                </p>
                <h3 class="card-trend">GRWM Minimal</h3>
                <p class="card-stats"><span>+12%</span></p>
                <p class="card-description">Good for constant contents</p>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-12 mb-4">
            <div class="trend-card">
                <p class="card-title">
                    <img class="me-1" src="{{ asset('assets/front/img/icons/arrow_top_right.svg') }}" alt="icon">
                    Future Trends
                </p>
                <h3 class="card-trend">Flash Transition</h3>
                <p class="card-stats"><span>+12%</span></p>
                <p class="card-description">
                    Previsto in forte ascesa nei prossimi 3 giorni
                </p>
            </div>
        </div>

    </section>
    <!-- ================= ACCOUNT NAME LIST ================= -->
    <div class="d-flex gap-2 mb-4">

        @foreach ($instagramAccounts as $account)
            <section class="profile-info">
                <a href="javascript:void(0)"
                    class="social_username_btn_added social_username_btn
               {{ $activeAccountType === 'instagram' && $account->id == $activeAccountId ? 'active' : '' }}"
                    data-account-id="{{ $account->id }}" data-account-type="instagram">
                    <i class="fa fa-instagram me-1"></i>{{ $account->username }}
                </a>
            </section>
        @endforeach

        @foreach ($facebookPages as $page)
            <section class="profile-info">
                <a href="javascript:void(0)"
                    class="social_username_btn_added social_username_btn
               {{ $activeAccountType === 'facebook' && $page->id == $activeAccountId ? 'active' : '' }}"
                    data-account-id="{{ $page->id }}" data-account-type="facebook">
                    <i class="fa fa-facebook me-1"></i>{{ $page->page_name }}
                </a>
            </section>
        @endforeach

        @if ($instagramAccounts->isEmpty() && $facebookPages->isEmpty())
            <section class="profile-info opacity-25">
                <a class="social_username_btn_added active">
                    <i class="fa fa-user me-1"></i>No Account Connected
                </a>
            </section>
        @endif
    </div>


    <!-- Editorial -->
    <section class="editorial-plan">
        <h2 class="section-title">Editorial</h2>
        <p class="section-subtitle">
            Select the parameters and then generate your editorial plan:
        </p>

        <div class="input_select-buttons">
            <button class="btn input_select-btn active" data-type="post_list">
                Post List
            </button>
            <button class="btn input_select-btn" data-type="trends_growth">
                TRENDS GROWTH
            </button>
            <button class="btn input_select-btn" data-type="stable_trends">
                STABLE TRENDS
            </button>
            <button class="btn input_select-btn alert_tag dis_this" disabled>
                FUTURE TRENDS <i class="fa fa-lock ms-2"></i>
            </button>

            <div class="action-buttons">
                <button class="btn btn_generate" id="generateBtn">
                    <i class="fa fa-plus-circle me-1"></i> GENERATE
                </button>
                <button class="btn btn-generate">
                    <i class="fa fa-download me-1"></i> PDF DOWNLOAD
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
                </tbody>
            </table>
        </div>
    </section>



@endsection
@section('script')

    @if (session('success'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        </script>
    @endif

    <script>
        console.log('Dashboard JS loaded');

        /* =========================
           ACTIVE ACCOUNT SWITCH
        ========================== */
        const headerProfiles = document.querySelectorAll('.added_success_profile[data-account-id]');
        const usernameButtons = document.querySelectorAll('.social_username_btn[data-account-id]');

        function setActiveAccount(accountId, accountType) {
            if (!accountId || !accountType) {
                console.warn('Missing accountId or accountType', accountId, accountType);
                return;
            }

            // Remove all active
            headerProfiles.forEach(p => p.classList.remove('active'));
            usernameButtons.forEach(b => b.classList.remove('active'));

            // Activate header image
            document
                .querySelector(`.added_success_profile[data-account-id="${accountId}"][data-account-type="${accountType}"]`)
                ?.classList.add('active');

            // Activate name button
            document
                .querySelector(`.social_username_btn[data-account-id="${accountId}"][data-account-type="${accountType}"]`)
                ?.classList.add('active');

            // Save session
            fetch("{{ route('set.active.account') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    account_id: accountId,
                    account_type: accountType
                })
            });
        }

        /* Username click */
        usernameButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                setActiveAccount(
                    btn.dataset.accountId,
                    btn.dataset.accountType
                );
            });
        });

        /* Header image click */
        headerProfiles.forEach(profile => {
            profile.addEventListener('click', () => {
                setActiveAccount(
                    profile.dataset.accountId,
                    profile.dataset.accountType
                );
            });
        });

        /* =========================
           EDITORIAL BUTTON STATE
        ========================== */
        let selectedEditorialType = 'post_list';

        document.querySelectorAll('.input_select-btn:not(.dis_this)').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.input_select-btn')
                    .forEach(b => b.classList.remove('active'));

                this.classList.add('active');
                selectedEditorialType = this.dataset.type;

                console.log('Editorial selected:', selectedEditorialType);
            });
        });

        /* =========================
           GENERATE BUTTON
        ========================== */
        document.getElementById('generateBtn')?.addEventListener('click', function() {
            console.log('Generate clicked with:', selectedEditorialType);

            fetch("{{ route('editorial.generate') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        editorial_type: selectedEditorialType
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        console.error('Backend error:', data.error);
                        alert(data.error);
                        return;
                    }
                    renderEditorialTable(data.rows || []);
                })
                .catch(err => {
                    console.error('Request failed:', err);
                });
        });

        function renderEditorialTable(rows) {
            const tbody = document.querySelector('.editorial-table tbody');
            tbody.innerHTML = '';

            if (!rows.length) {
                tbody.innerHTML = `<tr><td colspan="4">No data found</td></tr>`;
                return;
            }

            rows.forEach(row => {
                tbody.innerHTML += `
            <tr>
                <td>${row.date ?? ''}</td>
                <td>${row.trend ?? ''}</td>
                <td><a href="#" class="copy-link">Copy</a></td>
                <td>${row.hashtags ?? ''}</td>
            </tr>
        `;
            });
        }

        document.addEventListener('DOMContentLoaded', function() {

            const addButton = document.getElementById('add_account_button');
            const addList = document.querySelector('.add_account_button_list');

            if (!addButton || !addList) {
                console.warn('Add account elements not found');
                return;
            }

            // Toggle popup
            addButton.addEventListener('click', function(event) {
                event.preventDefault();
                event.stopPropagation();

                if (addList.style.display === 'flex') {
                    addList.style.display = 'none';
                } else {
                    addList.style.display = 'flex';
                }
            });

            // Click outside → close
            document.addEventListener('click', function() {
                addList.style.display = 'none';
            });

            // Click inside → keep open
            addList.addEventListener('click', function(event) {
                event.stopPropagation();
            });

        });
    </script>

@endsection
