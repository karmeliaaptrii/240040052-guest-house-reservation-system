<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6><?= isset($edit_reservasi) && $edit_reservasi ? 'Edit Reservasi' : 'Tambah Reservasi'; ?></h6>
            </div>

            <div class="card-body">

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= isset($edit_reservasi) && $edit_reservasi ? site_url('reservasi/update/'.$edit_reservasi['id']) : site_url('reservasi/store'); ?>" method="post">

                    <div class="form-group">
                        <label>Nama Tamu</label>
                        <select name="tamu_id" class="form-control" required>
                            <option value="">-- Pilih Tamu --</option>

                            <?php foreach ($tamu as $t): ?>
                                <option value="<?= $t['id']; ?>"
                                    <?= isset($edit_reservasi['tamu_id']) && $edit_reservasi['tamu_id'] == $t['id'] ? 'selected' : ''; ?>>
                                    <?= html_escape($t['nama_tamu']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Check-in</label>
                        <input type="date"
                            name="tanggal_checkin"
                            id="tanggal_checkin"
                            class="form-control"
                            value="<?= isset($edit_reservasi['tanggal_checkin']) ? $edit_reservasi['tanggal_checkin'] : ''; ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Check-out</label>
                        <input type="date"
                            name="tanggal_checkout"
                            id="tanggal_checkout"
                            class="form-control"
                            value="<?= isset($edit_reservasi['tanggal_checkout']) ? $edit_reservasi['tanggal_checkout'] : ''; ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Tipe Kamar</label>
                        <select name="tipe_kamar_id"
                            id="tipe_kamar_id"
                            class="form-control"
                            required>

                            <option value="">-- Pilih Tipe Kamar --</option>

                            <?php foreach ($tipe_kamar as $tipe): ?>
                                <option value="<?= $tipe['id']; ?>"
                                    <?= isset($edit_reservasi['tipe_kamar_id']) && $edit_reservasi['tipe_kamar_id'] == $tipe['id'] ? 'selected' : ''; ?>>
                                    <?= html_escape($tipe['nama_tipe']); ?>
                                    - Rp<?= number_format($tipe['harga'], 0, ',', '.'); ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Kamar</label>
                        <input type="number"
                            name="jumlah_kamar"
                            id="jumlah_kamar"
                            class="form-control"
                            min="1"
                            value="<?= isset($edit_reservasi['jumlah_kamar']) ? $edit_reservasi['jumlah_kamar'] : '1'; ?>"
                            required>

                        <small id="keterangan_kamar" class="text-muted">
                            Pilih tanggal dan tipe kamar untuk memeriksa ketersediaan unit.
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Tamu</label>
                        <input type="number"
                            name="jumlah_tamu"
                            class="form-control"
                            min="1"
                            value="<?= isset($edit_reservasi['jumlah_tamu']) ? $edit_reservasi['jumlah_tamu'] : '1'; ?>"
                            required>
                    </div>

                    <?php if (isset($edit_reservasi) && $edit_reservasi): ?>
                        <div class="form-group">
                            <label>Status Reservasi</label>

                            <select name="status_reservasi" class="form-control" required>
                                <?php
                                $status = array(
                                    'Menunggu',
                                    'Menunggu pembayaran',
                                    'Menunggu verifikasi',
                                    'Dikonfirmasi',
                                    'Check-in',
                                    'Selesai',
                                    'Dibatalkan',
                                    'Ditolak'
                                );

                                foreach ($status as $s):
                                ?>
                                    <option value="<?= $s; ?>"
                                        <?= $edit_reservasi['status_reservasi'] == $s ? 'selected' : ''; ?>>
                                        <?= $s; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="btn bg-gradient-primary">
                        <?= isset($edit_reservasi) && $edit_reservasi ? 'Simpan Perubahan' : 'Tambah Reservasi'; ?>
                    </button>

                    <?php if (isset($edit_reservasi) && $edit_reservasi): ?>
                        <a href="<?= site_url('reservasi'); ?>" class="btn btn-secondary">
                            Batal
                        </a>
                    <?php endif; ?>

                </form>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <h6>Data Reservasi</h6>
            </div>

            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-3">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Tamu</th>
                                <th>Tipe Kamar</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Jumlah Kamar</th>
                                <th>Nomor Kamar</th>
                                <th>Jumlah Tamu</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($reservasi)): ?>
                                <?php $no = 1; foreach ($reservasi as $r): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td><?= html_escape($r['nama_tamu']); ?></td>

                                        <td>
                                            <?= !empty($r['nama_tipe'])
                                                ? html_escape($r['nama_tipe'])
                                                : 'Belum ditentukan'; ?>
                                        </td>

                                        <td><?= date('d-m-Y', strtotime($r['tanggal_checkin'])); ?></td>

                                        <td><?= date('d-m-Y', strtotime($r['tanggal_checkout'])); ?></td>

                                        <td><?= !empty($r['jumlah_kamar']) ? $r['jumlah_kamar'] : '1'; ?></td>

                                        <td>
                                            <?php if (!empty($r['daftar_nomor_kamar'])): ?>
                                                <?= html_escape($r['daftar_nomor_kamar']); ?>
                                            <?php else: ?>
                                                <span class="text-muted">Belum ditentukan</span>
                                            <?php endif; ?>
                                        </td>

                                        <td><?= $r['jumlah_tamu']; ?></td>

                                        <td>
                                            Rp<?= number_format($r['total_harga'], 0, ',', '.'); ?>
                                        </td>

                                        <td><?= html_escape($r['status_reservasi']); ?></td>

                                       
                                        <td>
                                            <a href="<?= site_url('reservasi/index/'.$r['id']); ?>"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <?php if ($r['status_reservasi'] == 'Check-in'): ?>
                                                <a href="<?= site_url('reservasi/atur_kamar/'.$r['id']); ?>"
                                                    class="btn btn-info btn-sm">
                                                    Atur Nomor Kamar
                                                </a>
                                            <?php endif; ?>

                                            <a href="<?= site_url('reservasi/delete/'.$r['id']); ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus reservasi ini?')">
                                                Hapus
                                            </a>
                                        </td>

                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="11" class="text-center">
                                        Belum ada data reservasi.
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



<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkin = document.getElementById('tanggal_checkin');
    const checkout = document.getElementById('tanggal_checkout');
    const tipeKamar = document.getElementById('tipe_kamar_id');
    const jumlahKamar = document.getElementById('jumlah_kamar');
    const keterangan = document.getElementById('keterangan_kamar');

    const url = '<?= site_url("reservasi/kamar_tersedia"); ?>';
    const editId = '<?= isset($edit_reservasi["id"]) ? $edit_reservasi["id"] : ""; ?>';

    let requestAktif = null;

    function cekKamar() {

        if (!checkin.value || !checkout.value || !tipeKamar.value) {
            keterangan.textContent =
                'Pilih tanggal check-in, check-out, dan tipe kamar.';
            jumlahKamar.removeAttribute('max');
            return;
        }

        if (checkout.value <= checkin.value) {
            keterangan.textContent =
                'Tanggal check-out harus setelah tanggal check-in.';
            jumlahKamar.removeAttribute('max');
            return;
        }

        if (requestAktif) {
            requestAktif.abort();
        }

        requestAktif = new AbortController();

        const params = new URLSearchParams({
            checkin: checkin.value,
            checkout: checkout.value,
            tipe_kamar_id: tipeKamar.value,
            reservasi_id: editId
        });

        keterangan.textContent = 'Sedang memeriksa ketersediaan...';
        jumlahKamar.disabled = true;

        fetch(url + '?' + params.toString(), {
            signal: requestAktif.signal
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Gagal mengambil data.');
            }

            return response.json();
        })
        .then(function (data) {

            const tersedia = Number(data.tersedia) || 0;

            jumlahKamar.max = tersedia;

            if (tersedia === 0) {
                keterangan.textContent =
                    'Maaf, tidak ada unit kamar tersedia pada tanggal tersebut.';
                jumlahKamar.value = '';
            } else {
                keterangan.textContent =
                    'Tersedia ' + tersedia + ' unit kamar pada tanggal tersebut.';

                if (Number(jumlahKamar.value) > tersedia) {
                    jumlahKamar.value = tersedia;
                }
            }
        })
        .catch(function (error) {
            if (error.name !== 'AbortError') {
                keterangan.textContent =
                    'Gagal memeriksa ketersediaan kamar.';
                console.error(error);
            }
        })
        .finally(function () {
            jumlahKamar.disabled = false;
            requestAktif = null;
        });
    }

    checkin.addEventListener('change', cekKamar);
    checkout.addEventListener('change', cekKamar);
    tipeKamar.addEventListener('change', cekKamar);

    cekKamar();

});
</script>

