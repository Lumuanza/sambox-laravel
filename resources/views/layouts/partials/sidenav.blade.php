                        <div class="nav">
                            @auth
                                @if (Auth::user())
                                    <div class="sb-sidenav-menu-heading">Core</div>
                                    <a class="nav-link" href="{{ route('dashboard') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                        Dashboard
                                    </a>
                                @endif
                                {{-- <div class="sb-sidenav-menu-heading">Interface</div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Layouts
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="layout-static.html">Static Navigation</a>
                                    <a class="nav-link" href="layout-sidenav-light.html">Light Sidenav</a>
                                </nav>
                            </div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                Pages
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                        Authentication
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="login.html">Login</a>
                                            <a class="nav-link" href="register.html">Register</a>
                                            <a class="nav-link" href="password.html">Forgot Password</a>
                                        </nav>
                                    </div>
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                                        Error
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="401.html">401 Page</a>
                                            <a class="nav-link" href="404.html">404 Page</a>
                                            <a class="nav-link" href="500.html">500 Page</a>
                                        </nav>
                                    </div>
                                </nav>
                            </div> --}}
                                @if (Auth::user()->role === 'admin')
                                    <div class="sb-sidenav-menu-heading">Administração</div>
                                    <a class="nav-link {{ $active('admin.doctors') }}" href="{{ route('admin.doctors') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-user-md"></i></div>
                                        Médicos
                                    </a>
                                    <a class="nav-link" href="{{ route('admin.doctors') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-user-nurse"></i></div>
                                        Enfermeiros
                                    </a>
                                @endif
                                @if (Auth::user()->role === 'admin' || Auth::user()->role === 'reception')
                                    <div class="sb-sidenav-menu-heading">Recepção</div>
                                    <a class="nav-link" href="{{ route('patients.index') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-user-injured"></i></div>
                                        Pacientes
                                    </a>
                                    <a class="nav-link" href="{{ route('appointments.index') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-calendar"></i></div>
                                        Agedamentos
                                    </a>
                                @endif
                                @if (Auth::user()->role === 'doctor')
                                    <div class="sb-sidenav-menu-heading">Médico</div>
                                    <a class="nav-link" href="{{ route('consultations.index') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-stethoscope"></i></div>
                                        Consultas
                                    </a>
                                    <a class="nav-link" href="{{ route('prescriptions.index') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-list-alt"></i></div>
                                        Prescrição Médica
                                    </a>
                                @endif
                                @if (Auth::user()->role === 'nurse')
                                    <div class="sb-sidenav-menu-heading">Enfermagem</div>
                                    <a class="nav-link" href="{{ route('triages.index') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-stethoscope"></i></div>
                                        Triagens
                                    </a>
                                    <a class="nav-link" href="{{ route('referrals.index') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-notes-medical"></i></div>
                                        Encaminhamentos
                                    </a>
                                    <a class="nav-link" href="{{ route('observations.index') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-comment-medical"></i></div>
                                        Observações
                                    </a>
                                @endif
                            @endauth

                        </div>
