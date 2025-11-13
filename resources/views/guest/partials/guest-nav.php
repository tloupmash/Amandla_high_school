<header>
    <nav class="navbar navbar-light navbar-expand-lg bg-light shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="/">Amandla High School</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
                aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarScroll">
                <ul class="navbar-nav ms-auto my-2 my-lg-0 navbar-nav-scroll gap-3">
                    <li class="nav-item">
                        <a class="nav-link<?php if(isActive('')) { echo ' active'; } ?>" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php if(isActive('about-us')) { echo ' active'; } ?>" href="/about-us">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php if(isActive('contact-us')) { echo ' active'; } ?>" href="/contact-us">Contact Us</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto my-2 my-lg-0 navbar-nav-scroll gap-3">
                    <div class="row">
                        <div class="d-flex gap-3">
                            <a href="/admin/login" class="btn btn-sm btn-primary">Admin Login</a>
                            <a href="/parents/login" class="btn btn-sm btn-success">Parents Login</a>
                        </div>
                    </div>
                </ul>
            </div>
        </div>
    </nav>
</header>