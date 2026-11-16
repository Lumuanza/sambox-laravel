        <nav class="sb-topnav navbar navbar-expand navbar-light bg-primary">
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-0 order-lg-0 me-0 me-lg-0" id="sidebarToggle" href="#!"><i
                    class="fas fa-bars  text-black"></i></button>
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3 text-uppercase  fw-bold" href="{{ url('/') }}">
                {{-- <img src="{{ asset('assets/img/favicons/favicon-32x32.png') }}" alt="Logo" width="30" height="30" class="d-inline-block align-text-top"> --}}
                {{ config('app.name', 'Laravel') }}
            </a>

            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                {{--     <div class="input-group">
                    <input class="form-control" type="text" placeholder="Procurar" aria-label="Procurar"
                        aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-dark" id="btnNavbarSearch" type="button"><i
                            class="fas fa-search"></i></button>
                </div> --}}
            </form>
            <!-- Navbar-->

            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">

                <!-- Authentication Links -->
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}"><i class="fa fa-sign-in-alt fa-lg"></i>

                            </a>
                        </li>
                    @endif
                    {{--
                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}"> {{ __('Register') }}</a>
                        </li>
                    @endif --}}
                @else
                    <!-- Ícone do sino -->
                    <li class="nav-item">

                        <a class="nav-link {{ $active('notifications.index') }}" id="dropdownMenuLink"
                            href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i
                                class="fas fa-bell fa-fw fa-lg"></i>
                        </a>

                    </li>

                    <!-- Perfil -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ $active('profile.edit') }}" id="navbarDropdown" href="#"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false"><i
                                class="fas fa-user fa-fw fa-lg"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fa fa-user fa-fw"></i>
                                    Perfil</a></li>
                            <li><a class="dropdown-item" href="#!"><i class="fa fa-cogs fa-fw"></i> Configurações</a>
                            </li>
                            <li>
                                {{-- <a class="dropdown-item" href="{{ route('activity.logs') }}"><i
                                        class="fa fa-history fa-fw"></i> Registro de
                                    Atividade</a> --}}
                            </li>
                            <li>
                                <hr class="dropdown-divider" />
                            </li>

                            <li class="dropdown-item text-center">
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>

                                <a href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Logout
                                </a>

                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </nav>
