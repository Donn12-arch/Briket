<div class="col-12">
    <!-- Kop Surat -->
    <div style="text-align:center; margin-bottom:20px;">
       <!-- <img src="<?= base_url('assets/logo.png') ?>" alt="Logo" style="height:70px; margin-bottom:10px;"> -->
        <h2 style="margin:0;">Pabrik Briket</h2>
        <p style="margin:0;">Kamang, Kabupaten Agam, Provinsi Sumatera Barat</p>
        <hr style="border:1px solid #333; margin-top:10px;">
    </div>
    <!-- Main content -->
    <div class="invoice p-3 mb-3">
        <!-- title row -->
        <div class="row">
            <div class="col-12">
                <h4>
                    <i class="fas fa-shopping-cart"></i> <?= $title ?>
                    <small class="float-right">
                        Dari Tanggal : <?= date('d-m-Y', strtotime($tanggal_awal)) ?>
                        Sampai Tanggal : <?= date('d-m-Y', strtotime($tanggal_akhir)) ?>
                    </small>
                </h4>
            </div>
            <!-- /.col -->
        </div>


        <!-- Table row -->
        <div class="row">
            <div class="col-12">
                <!-- DEBUG DATA -->
                <?php // Hapus baris ini jika sudah yakin field benar
                // echo '<pre>'; print_r($laporan); echo '</pre>'; 
                ?>
            </div>
            <div class="col-12 table-responsive">
                <table class="table table-bordered table-hover" style="background:#fff;">
                    <thead class="thead-dark">
                        <tr style="background:#343a40; color:#fff;">
                            <th style="text-align:center;">No</th>
                            <th style="text-align:center;">Nama Barang</th>
                            <th style="text-align:center;">Harga Satuan</th>
                            <th style="text-align:center;">Qty</th>
                            <th style="text-align:center;">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $grand_total = 0;
                        if (!empty($laporan)) {
                            foreach ($laporan as $key => $value) {
                                $tot_harga = $value->qty * $value->harga;
                                $grand_total = $grand_total + $tot_harga;
                        ?>
                                <tr style="text-align:center;">
                                    <td><?= $no++ ?></td>
                                    <td><?= $value->nama_barang ?></td>
                                    <td>Rp. <?= number_format($value->harga, 0) ?></td>
                                    <td><?= $value->qty ?></td>
                                    <td>Rp. <?= number_format($tot_harga, 0) ?></td>
                                </tr>
                        <?php } 
                        } else { ?>
                            <tr>
                                <td colspan="6" style="text-align:center; color:#888;">Tidak ada data pada rentang tanggal ini.</td>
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
            <!-- /.col -->
        </div>
        <!-- /.row -->



        <!-- Penanggung Jawab -->
        <div class="row" style="margin-top:40px;">
            <div class="col-12">
                <div style="width:300px; float:right; text-align:center;">
                    <p style="margin-bottom:60px;">Penanggung Jawab,<br><br></p>
                    <b style="font-size:1.1em; text-decoration:underline;">Imam Hanafi</b><br>
                    <span>Pemilik Toko</span>
                </div>
            </div>
        </div>
        <!-- this row will not appear when printing -->
        <div class="row no-print">
            <div class="col-12">
                <a href="<?= base_url('laporan') ?>" class="btn btn-default mr-2">
                    <i class="fas fa-arrow-left"></i> Kembali ke Laporan
                </a>
                <button class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
            </div>
        </div>
    </div>
    <!-- /.invoice -->
</div><!-- /.col -->
</div><!-- /.row -->