<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
        <?= $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8 col-md-10 mx-auto">
        <div class="card">
            <div class="card-header pb-0">
                <h6>Profil Saya</h6>
                <p class="text-sm mb-0">
                    Kelola informasi akun yang sedang digunakan.
                </p>
            </div>

            <div class="card-body">
                <form action="<?= site_url('profile/update'); ?>" method="post">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="<?= html_escape($user['name']); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= html_escape($user['email']); ?>"
                            required
                        >
                    </div>

                    <hr>

                    <h6>Ganti Password</h6>
                    <p class="text-sm text-muted">
                        Kosongkan jika tidak ingin mengganti password.
                    </p>

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password baru"
                        >
                    </div>

                    <button type="submit" class="btn bg-gradient-primary">
                        Simpan Perubahan
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>
