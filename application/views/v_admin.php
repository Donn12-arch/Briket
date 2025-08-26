<div class="col-lg-3 col-6">
	<!-- small box -->
	<div class="small-box bg-info">
		<div class="inner">
			<h3><?= $total_pesanan_masuk ?></h3>

			<p>Total Orderan</p>
		</div>
		<div class="icon">
			<i class="ion ion-bag"></i>
		</div>
		<a href="<?= base_url('admin/pesanan_masuk')  ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
	</div>
</div>

<div class="col-lg-3 col-6">
	<!-- small box -->
	<div class="small-box bg-success">
		<div class="inner">
			<h3><?= $total_barang ?></h3>

			<p>Total Barang</p>
		</div>
		<div class="icon">
			<i class="fas  fa-birthday-cake"></i>
		</div>
		<a href="<?= base_url('barang') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
	</div>
</div>

<div class="col-lg-3 col-6">
	<!-- small box -->
	<div class="small-box bg-warning">
		<div class="inner">
			<h3><?= $total_pelanggan ?></h3>

			<p>Pelanggan</p>
		</div>
		<a href="<?= base_url('pelanggan') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
		<div class="icon">
			<i class="fas fa-users"></i>
		</div>
		<a href="#" class="small-box-footer"></a>
	</div>
</div>
<div class="col-lg-3 col-6">
    <!-- small box -->
    <div class="small-box bg-danger">
        <div class="inner">
            <h3>
                <input type="number" id="diskon" value="10" min="0" max="100" style="width: 60px;" /> %
            </h3>
            <p>Diskon</p>
        </div>
        <div class="icon">
            <i class="fas fa-percent"></i>
        </div>
        <a href="#" class="small-box-footer">Set Diskon <i class="fas fa-arrow-circle-right"></i></a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('#diskon').on('change', function() {
        var diskon = $(this).val();
        
        // Validasi input
        if(diskon < 0 || diskon > 100) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Masukkan nilai diskon antara 0-100%',
                confirmButtonColor: '#3085d6',
            });
            $('#diskon').val(10); // Reset ke default
            return;
        }

        $.ajax({
            type: "POST",
            url: "<?= base_url('admin/set_diskon') ?>",
            data: { diskon: diskon },
            dataType: "json",
            success: function(response) {
                if(response.status == 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Diskon ' + diskon + '% berhasil diterapkan',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    
                    // Jika perlu reload halaman cekout
                    // setTimeout(function() {
                    //     window.location.reload();
                    // }, 1500);
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat menyimpan diskon',
                    confirmButtonColor: '#3085d6',
                });
                $('#diskon').val(10); // Reset ke default
            }
        });
    });
});
</script>


