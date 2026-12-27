<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4"
    id="sidenav-main">

    <div class="sidenav-header">
        <a class="navbar-brand m-0" href="<?= site_url('dashboard'); ?>">
            <img src="<?= base_url('assets/img/guest_house_logo.png'); ?>"
                class="navbar-brand-img" alt="Guest House"
                style="width: 45px; height: 45px; object-fit: contain;">
            <span class="ms-1 font-weight-bold">Guest House</span>
        </a>
    </div>

    <hr class="horizontal dark mt-0">

    <div class="collapse navbar-collapse w-auto">
        <ul class="navbar-nav">

            <?php foreach ($menus as $m): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(1) == $m['url']) ? 'active' : ''; ?>"
                        href="<?= site_url($m['url']); ?>">

                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="<?= $m['icon']; ?> text-dark text-sm opacity-10"></i>
                        </div>

                        <span class="nav-link-text ms-1">
                            <?= html_escape($m['title']); ?>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>

        </ul>
    </div>
</aside>
