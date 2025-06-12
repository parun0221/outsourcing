<aside>
        <div style="display: flex; align-items: center; margin-bottom: 2rem;">
            <button id="toggle">
                <i class="fi fi-rr-list"></i>
            </button>
            <img src="img/jagoit.png" alt="Jago Logo" class="logo-img">
        </div>
        <div class="link">
            <ul>
                <li>
                    <a href="/dashboard" class="d-flex align-items-center text-decoration-none text-dark">
                        <i class="fi fi-rr-home"></i>
                        <label class="ms-2">Dashboard</label>
                    </a>
                </li>

                <li>
                    <a href="/attendance" class="d-flex align-items-center text-decoration-none text-dark">
                        <i class="fi fi-rr-home"></i>
                        <label class="ms-2">Absensi</label>
                    </a>
                </li>

                <li>
                    <a href="/weekly-reports" class="d-flex align-items-center text-decoration-none text-dark">
                        <i class="fi fi-rr-chart-histogram"></i>
                        <label class="ms-2">Report</label>
                    </a>
                </li>

                <li style="margin-top:360px">
                    <a class="nav-link dropdown-toggle d-flex align-items-center text-decoration-none text-dark" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-weight:normal;">
                        <ion-icon name="person-circle-outline" size="large"></ion-icon>
                        <label class="ms-2">{{ Str::limit(Auth::user()->name, 10, '...') }}</label>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/profile">Edit</a></li>
                        <li style="margin-top:-10px">
                            <form  action="/logout">
                                @csrf
                                <a href="/logout"
                                    onclick="event.preventDefault();
                                        this.closest('form').submit();" class="dropdown-item">
                                    {{ __('Log Out') }}
                                </a>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </aside>