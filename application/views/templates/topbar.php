<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">

    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl">
        <div class="container-fluid py-1 px-3">

            <h6 class="font-weight-bolder mb-0">
                <?= isset($title) ? html_escape($title) : 'Dashboard'; ?>
            </h6>

            <div class="d-flex align-items-center">
                <span class="text-sm me-3">
                    Halo, <?= html_escape($this->session->userdata('name')); ?>
                </span>

                <a href="http://localhost/guest_house/index.php/auth/logout"
                class="btn btn-sm bg-gradient-danger mb-0">
                    Logout
                </a>
            </div>

        </div>
    </nav>

    <div class="container-fluid py-4">
