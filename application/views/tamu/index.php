<div class="row">
    <div class="col-12">

        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>
                    <?= !empty($edit_tamu) ? 'Edit Data Tamu' : 'Tambah Data Tamu'; ?>
                </h6>
            </div>

            <div class="card-body">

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

                <form action="<?= !empty($edit_tamu)
                    ? site_url('tamu/update/'.$edit_tamu['id'])
                    : site_url('tamu/store'); ?>"
                    method="post">

                    <div class="mb-3">
                        <label>Nama Tamu</label>
                        <input type="text" name="nama_tamu"
                            class="form-control"
                            value="<?= !empty($edit_tamu) ? html_escape($edit_tamu['nama_tamu']) : ''; ?>"
                            placeholder="Masukkan nama tamu" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email"
                            class="form-control"
                            value="<?= !empty($edit_tamu) ? html_escape($edit_tamu['email']) : ''; ?>"
                            placeholder="Contoh: tamu@email.com">
                    </div>

                    <div class="mb-3">
                        <label>Nomor Telepon</label>
                        <input type="text" name="no_telepon"
                            class="form-control"
                            value="<?= !empty($edit_tamu) ? html_escape($edit_tamu['no_telepon']) : ''; ?>"
                            placeholder="Masukkan nomor telepon" required>
                    </div>

                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat"
                            class="form-control" rows="3"
                            placeholder="Masukkan alamat tamu"><?= !empty($edit_tamu) ? html_escape($edit_tamu['alamat']) : ''; ?></textarea>
                    </div>

                    <button type="submit" class="btn bg-gradient-primary">
                        <?= !empty($edit_tamu) ? 'Simpan Perubahan' : 'Simpan Tamu'; ?>
                    </button>

                    <?php if (!empty($edit_tamu)): ?>
                        <a href="<?= site_url('tamu'); ?>"
                           class="btn btn-secondary">
                            Batal
                        </a>
                    <?php endif; ?>

                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header pb-0">
                <h6>Daftar Data Tamu</h6>
            </div>

            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-3">
                    <table class="table align-items-center mb-0">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Tamu</th>
                                <th>Email</th>
                                <th>Nomor Telepon</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($tamu)): ?>
                                <?php $no = 1; ?>

                                <?php foreach ($tamu as $t): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= html_escape($t['nama_tamu']); ?></td>
                                        <td><?= html_escape($t['email']); ?></td>
                                        <td><?= html_escape($t['no_telepon']); ?></td>
                                        <td><?= html_escape($t['alamat']); ?></td>
                                        <td>
                                            <a href="<?= site_url('tamu/index/'.$t['id']); ?>"
                                               class="btn btn-sm bg-gradient-info">
                                                Edit
                                            </a>

                                            <a href="<?= site_url('tamu/delete/'.$t['id']); ?>"
                                               class="btn btn-sm bg-gradient-danger"
                                               onclick="return confirm('Yakin ingin menghapus data tamu ini?')">
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Belum ada data tamu.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
