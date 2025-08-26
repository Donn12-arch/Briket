<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<div class="container mx-auto">
    <div class="flex flex-wrap gap-6">
        <!-- Card 1 -->
        <div class="flex-1 min-w-[300px] bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">Laporan Harian</h3>
            </div>
            <div class="p-6">
                <?php echo form_open('laporan/lap_harian') ?>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                            <input type="date" name="tanggal_awal" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                            <input type="date" name="tanggal_akhir" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <button type="submit" class="mt-4 w-full bg-blue-600 hover:bg-green-700 text-white py-2 px-4 rounded-md flex items-center justify-center">
                            <i class="fas fa-print mr-2"></i> Cetak Laporan
                        </button>
                    </div>
                <?php echo form_close() ?>
            </div>
        </div>
        
        <!-- Card 2 -->
        <div class="flex-1 min-w-[300px] bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">Laporan Bulanan</h3>
            </div>
            <div class="p-6">
                <?php echo form_open('laporan/lap_bulanan') ?>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
                            <select name="bulan" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2" required>
                                <option value="">Pilih Bulan</option>
                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo date('F', mktime(0, 0, 0, $i, 1)); ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                            <select name="tahun" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2" required>
                                <option value="">Pilih Tahun</option>
                                <?php for ($year = date('Y'); $year >= 2000; $year--): ?>
                                    <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <button type="submit" class="mt-4 w-full bg-blue-600 hover:bg-green-700 text-white py-2 px-4 rounded-md flex items-center justify-center">
                            <i class="fas fa-print mr-2"></i> Cetak Laporan
                        </button>
                    </div>
                <?php echo form_close() ?>
            </div>
        </div>
        
        <!-- Card 3 -->
        <div class="flex-1 min-w-[300px] bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">Laporan Tahunan</h3>
            </div>
            <div class="p-6">
                <?php echo form_open('laporan/lap_tahunan') ?>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                            <select name="tahun" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2" required>
                                <option value="">Pilih Tahun</option>
                                <?php for ($year = date('Y'); $year >= 2000; $year--): ?>
                                    <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div> 
                        <button type="submit" class="mt-4 w-full bg-blue-600 hover:bg-green-700 text-white py-2 px-4 rounded-md flex items-center justify-center">
                            <i class="fas fa-print mr-2"></i> Cetak Laporan
                        </button>
                    </div>
                <?php echo form_close() ?>
            </div>
        </div>
    </div>
</div>
