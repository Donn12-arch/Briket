<div class="col-12">
    <div style="text-align:center; margin-bottom:20px;">
       <!-- <img src="<?= base_url('assets/logo.png') ?>" alt="Logo" style="height:70px; margin-bottom:10px;"> -->
        <h2 style="margin:0;">Pabrik Briket</h2>
        <p style="margin:0;">Kamang, Kabupaten Agam, Provinsi Sumatera Barat</p>
        <hr style="border:1px solid #333; margin-top:10px;">
    </div>
    <div class="invoice p-3 mb-3">
        <div class="row">
            <div class="col-12">
                <h4>
                    <i class="fas fa-shopping-cart"></i> <?= $title ?>
                    <small class="float-right">Tahun: <?= $tahun ?></small>
                </h4>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12 table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Harga Satuan</th>
                            <th>Quantity</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $grand_total = 0;
                        foreach ($laporan as $item) {
                            $grand_total += $item->total_harga; // Total harga per barang
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($item->nama_barang) ?></td>
                            <td class="text-right">Rp <?= number_format($item->harga_satuan, 0, ',', '.') ?></td>
                            <td class="text-center"><?= $item->quantity ?></td>
                            <td class="text-right">Rp <?= number_format($item->total_harga, 0, ',', '.') ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr style="background:#f8f9fa; font-weight:bold;">
                            <td colspan="6" style="text-align:right; font-size:1.2em;">
                                Grand Total : <span style="font-weight:bold; color:#007bff;">Rp. <?= number_format($grand_total, 0,',', '.') ?></span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="row" style="margin-top:40px;">
            <div class="col-12">
                <div style="width:300px; float:right; text-align:center;">
                    <p style="margin-bottom:60px;">Penanggung Jawab,<br><br></p>
                    <b style="font-size:1.1em; text-decoration:underline;">Imam Hanafi</b><br>
                    <span>Pemilik Toko</span>
                </div>
            </div>
        </div>

        <div class="row no-print mt-3">
            <div class="col-12">
                <a href="<?= base_url('laporan') ?>" class="btn btn-default mr-2">
                    <i class="fas fa-arrow-left"></i> Kembali ke Laporan
                </a>
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak Laporan
                </button>
            </div>
        </div>
    </div>
</div>
