<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success text-white">
        <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger text-white">
        <?= $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>

<style>
    .user-table th,
    .user-table td {
        vertical-align: middle;
    }

    .user-actions {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 10px;
        flex-wrap: nowrap;
    }

    .user-actions .btn {
        width: 90px;
        margin: 0;
        padding: 9px 8px;
        text-align: center;
        white-space: nowrap;
    }

    .user-table {
        min-width: 700px;
    }
</style>

<div class="row g-4 align-items-start">

    <div class="col-xl-4 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header pb-0">
                <h6>
                    <?= $edit_user ? 'Ubah User' : 'Tambah User Baru'; ?>
                </h6>
                <p class="text-sm text-secondary">
                    Kelola akun pengguna sistem.
                </p>
            </div>

            <div class="card-body">
                <form method="post"
                    action="<?= $edit_user
                        ? site_url('users/update/' . $edit_user['id'])
                        : site_url('users/store'); ?>">

                    <div class="mb-3">
                        <label class="form-control-label">Nama Lengkap</label>
                        <input type="text"
                            name="name"
                            class="form-control"
                            value="<?= $edit_user
                                ? html_escape($edit_user['name'])
                                : ''; ?>"
                            placeholder="Masukkan nama lengkap"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-control-label">Email</label>
                        <input type="email"
                            name="email"
                            class="form-control"
                            value="<?= $edit_user
                                ? html_escape($edit_user['email'])
                                : ''; ?>"
                            placeholder="contoh@email.com"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-control-label">
                            Password
                            <?php if ($edit_user): ?>
                                <small class="text-secondary">
                                    (Kosongkan jika tidak diubah)
                                </small>
                            <?php endif; ?>
                        </label>

                        <input type="password"
                            name="password"
                            class="form-control"
                            placeholder="<?= $edit_user
                                ? 'Masukkan password baru jika ingin mengubah'
                                : 'Masukkan password'; ?>"
                            <?= $edit_user ? '' : 'required'; ?>>
                    </div>

                    <div class="mb-3">
                        <label class="form-control-label">Role</label>
                        <select name="role_id" class="form-control" required>
                            <option value="">-- Pilih Role --</option>

                            <?php foreach ($roles as $r): ?>
                                <option value="<?= $r['id']; ?>"
                                    <?= ($edit_user && $edit_user['role_id'] == $r['id'])
                                        ? 'selected'
                                        : ''; ?>>
                                    <?= html_escape($r['role_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit"
                        class="btn bg-gradient-primary w-100 mb-0">
                        Simpan User
                    </button>

                    <?php if ($edit_user): ?>
                        <a href="<?= site_url('users'); ?>"
                            class="btn btn-outline-secondary w-100 mt-2 mb-0">
                            Batal
                        </a>
                    <?php endif; ?>

                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-8 col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header pb-0">
                <h6>Daftar Pengguna Sistem</h6>
                <p class="text-sm text-secondary">
                    Data akun dan role pengguna.
                </p>
            </div>

            <div class="card-body px-3 pt-0">
                <div class="table-responsive">
                    <table class="table user-table align-items-center mb-0">

                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td>
                                        <span class="text-sm font-weight-bold">
                                            <?= html_escape($u['name']); ?>
                                        </span>
                                    </td>

                                    <td class="text-sm">
                                        <?= html_escape($u['email']); ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-gradient-info">
                                            <?= html_escape($u['role_name']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="user-actions">

                                            <a href="<?= site_url('users/index/' . $u['id']); ?>"
                                                class="btn btn-sm bg-gradient-warning">
                                                Edit
                                            </a>

                                            <?php if ($u['id'] != $this->session->userdata('user_id')): ?>
                                                <a href="<?= site_url('users/delete/' . $u['id']); ?>"
                                                    class="btn btn-sm bg-gradient-danger"
                                                    onclick="return confirm('Yakin ingin menghapus user ini?')">
                                                    Hapus
                                                </a>
                                            <?php endif; ?>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
