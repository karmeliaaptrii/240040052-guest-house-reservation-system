
<section style="min-height:80vh; padding:60px 8%; background:#f8f5f2;">
    <div style="max-width:850px; margin:0 auto;">

        <div style="text-align:center; margin-bottom:35px;">
            <p style="color:#a77d5d; font-size:12px; letter-spacing:3px; font-weight:600;">
                RESERVATION STATUS
            </p>

            <h2 style="color:#8b6b52; font-family:'Playfair Display',serif; font-size:36px;">
                Cek Reservasi
            </h2>

            <p style="color:#75685e;">
                Masukkan kode reservasi dan nomor HP untuk melihat status pemesananmu.
            </p>
        </div>

        <!-- NOTIFIKASI ERROR -->
        <?php if ($this->session->flashdata('error')): ?>
            <div style="background:#ffebee; color:#c62828; padding:15px; border-radius:10px; margin-bottom:20px;">
                <?= html_escape($this->session->flashdata('error')); ?>
            </div>
        <?php endif; ?>

        <!-- FORM PENCARIAN -->
        <div style="background:#fffdf9; padding:30px; border-radius:15px; box-shadow:0 5px 20px rgba(80,55,35,0.08); margin-bottom:25px;">

            <form action="<?= site_url('cek-reservasi/proses'); ?>" method="POST">

                <?php if ($this->config->item('csrf_protection')): ?>
                    <input
                        type="hidden"
                        name="<?= $this->security->get_csrf_token_name(); ?>"
                        value="<?= $this->security->get_csrf_hash(); ?>"
                    >
                <?php endif; ?>

                <div style="margin-bottom:20px;">
                    <label style="display:block; color:#75685e; margin-bottom:8px;">
                        Kode Reservasi
                    </label>

                    <input
                        type="text"
                        name="kode_reservasi"
                        class="form-control"
                        placeholder="Contoh: PKG-202612-000013"
                        required
                    >
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block; color:#75685e; margin-bottom:8px;">
                        Nomor HP Terdaftar
                    </label>

                    <input
                        type="text"
                        name="no_telepon"
                        class="form-control"
                        placeholder="Masukkan nomor HP saat reservasi"
                        required
                    >
                </div>

                <button type="submit" style="width:100%; border:none; background:#a77d5d; color:white; padding:14px; border-radius:30px; cursor:pointer;">
                    Cek Status Reservasi
                </button>

            </form>
        </div>

        <!-- HASIL RESERVASI -->
        <?php if (!empty($hasil)): ?>

            <div style="background:#fffdf9; padding:30px; border-radius:15px; box-shadow:0 5px 20px rgba(80,55,35,0.08);">

                <h4 style="color:#8b6b52; margin-bottom:20px;">
                    Informasi Reservasi
                </h4>

                <table style="width:100%; color:#75685e; line-height:2.2;">

                    <tr>
                        <td>Nama Pemesan</td>
                        <td style="text-align:right;">
                            <?= html_escape($hasil['nama_tamu']); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Kode Reservasi</td>
                        <td style="text-align:right; font-weight:600;">
                            <?= html_escape(
                                !empty($hasil['kode_reservasi'])
                                    ? $hasil['kode_reservasi']
                                    : 'PKG-' . str_pad($hasil['id'], 6, '0', STR_PAD_LEFT)
                            ); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Tipe Kamar</td>
                        <td style="text-align:right;">
                            <?= html_escape($hasil['nama_tipe']); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Jumlah Kamar</td>
                        <td style="text-align:right;">
                            <?= (int) $hasil['jumlah_kamar']; ?> unit
                        </td>
                    </tr>

                    <tr>
                        <td>Check-in</td>
                        <td style="text-align:right;">
                            <?= date('d-m-Y', strtotime($hasil['tanggal_checkin'])); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Check-out</td>
                        <td style="text-align:right;">
                            <?= date('d-m-Y', strtotime($hasil['tanggal_checkout'])); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Total Pembayaran</td>
                        <td style="text-align:right;">
                            Rp <?= number_format($hasil['total_harga'], 0, ',', '.'); ?>
                        </td>
                    </tr>

                </table>

                <hr style="border-color:#eadfd5; margin:20px 0;">

                <p style="color:#75685e;">
                    Status Reservasi:
                    <strong>
                        <?= html_escape($hasil['status_reservasi']); ?>
                    </strong>
                </p>

                <p style="color:#75685e;">
                    Status Pembayaran:
                    <strong>
                        <?= !empty($hasil['status_pembayaran'])
                            ? html_escape($hasil['status_pembayaran'])
                            : 'Belum ada pembayaran'; ?>
                    </strong>
                </p>

                <?php if (
                    !empty($hasil['status_pembayaran']) &&
                    $hasil['status_pembayaran'] === 'Menunggu verifikasi'
                ): ?>

                    <p style="color:#a77d5d; line-height:1.8;">
                        Bukti pembayaran sudah diterima. Administrator sedang memeriksa pembayaranmu. Silakan cek kembali halaman ini untuk melihat pembaruan status.
                    </p>

                <?php elseif (
                    !empty($hasil['status_pembayaran']) &&
                    $hasil['status_pembayaran'] === 'Berhasil'
                ): ?>

                    <p style="color:#2e7d32; line-height:1.8;">
                        Pembayaran telah berhasil diverifikasi. Terima kasih telah melakukan reservasi.
                    </p>

                <?php elseif (
                    !empty($hasil['status_pembayaran']) &&
                    $hasil['status_pembayaran'] === 'Ditolak'
                ): ?>

                    <p style="color:#c62828; line-height:1.8;">
                        Pembayaran belum dapat diterima. Silakan hubungi pengelola untuk mendapatkan informasi lebih lanjut.
                    </p>

                <?php else: ?>

                    <p style="color:#a77d5d; line-height:1.8;">
                        Reservasi kamu belum memiliki pembayaran yang diunggah.
                    </p>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>
</section>
