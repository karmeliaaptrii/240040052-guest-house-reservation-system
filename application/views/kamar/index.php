
<div class="row">
    <div class="col-12">

        <!-- FORM TAMBAH / EDIT UNIT KAMAR -->
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>
                    <?= !empty($edit_kamar) ? 'Edit Unit Kamar' : 'Tambah Unit Kamar'; ?>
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

                <form action="<?= !empty($edit_kamar)
                    ? site_url('kamar/update/'.$edit_kamar['id'])
                    : site_url('kamar/store'); ?>"
                    method="post">

                    <!-- NOMOR KAMAR -->
                    <div class="mb-3">
                        <label class="form-label">Nomor Kamar</label>

                        <input type="text"
                            name="nama_kamar"
                            class="form-control"
                            value="<?= !empty($edit_kamar) ? html_escape($edit_kamar['nama_kamar']) : ''; ?>"
                            placeholder="Contoh: 101"
                            required>
                    </div>

                    <!-- PILIH TIPE KAMAR -->
                    <div class="mb-3">
                        <label class="form-label">Tipe Kamar</label>

                        <select name="tipe_kamar_id"
                            class="form-control"
                            required>

                            <option value="">-- Pilih Tipe Kamar --</option>

                            <?php if (!empty($daftar_tipe)): ?>
                                <?php foreach ($daftar_tipe as $tipe): ?>

                                    <option value="<?= $tipe['id']; ?>"
                                        <?= !empty($edit_kamar) && $edit_kamar['tipe_kamar_id'] == $tipe['id'] ? 'selected' : ''; ?>>

                                        <?= html_escape($tipe['nama_tipe']); ?>
                                        - Rp <?= number_format($tipe['harga'], 0, ',', '.'); ?>

                                    </option>

                                <?php endforeach; ?>
                            <?php endif; ?>

                        </select>
                    </div>

                    <!-- STATUS KAMAR -->
                    <div class="mb-3">
                        <label class="form-label">Status Kamar</label>

                        <select name="status"
                            class="form-control"
                            required>

                            <option value="">-- Pilih Status --</option>

                            <option value="Tersedia"
                                <?= !empty($edit_kamar) && $edit_kamar['status'] == 'Tersedia' ? 'selected' : ''; ?>>
                                Tersedia
                            </option>

                            <option value="Terisi"
                                <?= !empty($edit_kamar) && $edit_kamar['status'] == 'Terisi' ? 'selected' : ''; ?>>
                                Terisi
                            </option>

                            <option value="Perbaikan"
                                <?= !empty($edit_kamar) && $edit_kamar['status'] == 'Perbaikan' ? 'selected' : ''; ?>>
                                Perbaikan
                            </option>

                        </select>
                    </div>

                    <button type="submit" class="btn bg-gradient-primary">
                        <?= !empty($edit_kamar) ? 'Simpan Perubahan' : 'Tambah Unit Kamar'; ?>
                    </button>

                    <?php if (!empty($edit_kamar)): ?>
                        <a href="<?= site_url('kamar'); ?>"
                            class="btn btn-secondary">
                            Batal
                        </a>
                    <?php endif; ?>

                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header pb-0">
                <h6>Daftar Unit Kamar</h6>
                <p class="text-sm mb-0">
                    Daftar nomor kamar berdasarkan tipe dan status masing-masing unit.
                </p>
            </div>

            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-3">

                    <table class="table align-items-center mb-0">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Kamar</th>
                                <th>Tipe Kamar</th>
                                <th>Harga/Malam</th>
                                <th>Fasilitas</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($kamar)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($kamar as $k): ?>

                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <span class="font-weight-bold">
                                                <?= html_escape($k['nama_kamar']); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= html_escape($k['nama_tipe'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($k['harga_tipe'] ?? 0, 0, ',', '.'); ?>
                                        </td>

                                        <td>
                                            <?= html_escape($k['fasilitas_tipe'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            <?php if ($k['status'] == 'Tersedia'): ?>
                                                <span class="badge bg-gradient-success">
                                                    Tersedia
                                                </span>

                                            <?php elseif ($k['status'] == 'Terisi'): ?>
                                                <span class="badge bg-gradient-warning">
                                                    Terisi
                                                </span>

                                            <?php else: ?>
                                                <span class="badge bg-gradient-danger">
                                                    Perbaikan
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <a href="<?= site_url('kamar/index/'.$k['id']); ?>"
                                                class="btn btn-sm bg-gradient-info">
                                                Edit
                                            </a>

                                            <a href="<?= site_url('kamar/delete/'.$k['id']); ?>"
                                                class="btn btn-sm bg-gradient-danger"
                                                onclick="return confirm('Yakin ingin menghapus unit kamar ini?')">
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="text-center">
                                        Belum ada unit kamar.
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
