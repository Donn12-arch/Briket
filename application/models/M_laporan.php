<?php


defined('BASEPATH') or exit('No direct script access allowed');

class M_laporan extends CI_Model
{
    public function lap_harian($tgl_awal, $tgl_akhir)
    {
        $this->db->select('*');
        $this->db->from('tbl_rinci_transaksi');
        $this->db->join('tbl_transaksi', 'tbl_transaksi.no_order = tbl_rinci_transaksi.no_order', 'left');
        $this->db->join('tbl_barang', 'tbl_barang.id_barang = tbl_rinci_transaksi.id_barang', 'left');
        $this->db->where('DATE(tbl_transaksi.tgl_order) >=', $tgl_awal);
        $this->db->where('DATE(tbl_transaksi.tgl_order) <=', $tgl_akhir);
        return $this->db->get()->result();
    }

    // Pada Model (M_laporan.php)
public function lap_bulanan($bulan, $tahun)
{
    $this->db->select('
        tbl_barang.nama_barang,
        tbl_barang.harga,
        SUM(tbl_rinci_transaksi.qty) as quantity,
        tbl_barang.harga as harga_satuan,
        SUM(tbl_transaksi.grand_total) as total_harga,
        COUNT(tbl_rinci_transaksi.no_order) as jumlah_transaksi
    ');
    
    $this->db->from('tbl_rinci_transaksi');
    $this->db->join('tbl_transaksi', 'tbl_transaksi.no_order = tbl_rinci_transaksi.no_order');
    $this->db->join('tbl_barang', 'tbl_barang.id_barang = tbl_rinci_transaksi.id_barang');
    
    $this->db->where('MONTH(tbl_transaksi.tgl_order)', $bulan);
    $this->db->where('YEAR(tbl_transaksi.tgl_order)', $tahun);
    $this->db->where('tbl_transaksi.status_bayar', 1);
    
    $this->db->group_by('tbl_barang.id_barang');
    $this->db->order_by('tbl_barang.nama_barang', 'ASC');
    
    return $this->db->get()->result();
}


    public function lap_tahunan($tahun)
{
    $this->db->select('
        tbl_barang.nama_barang,
        tbl_barang.harga as harga_satuan,
        SUM(tbl_rinci_transaksi.qty) as quantity,
        SUM(tbl_transaksi.grand_total) as total_harga
    ');
    
    $this->db->from('tbl_rinci_transaksi');
    $this->db->join('tbl_transaksi', 'tbl_transaksi.no_order = tbl_rinci_transaksi.no_order', 'left');
    $this->db->join('tbl_barang', 'tbl_barang.id_barang = tbl_rinci_transaksi.id_barang', 'left');
    
    $this->db->where('YEAR(tbl_transaksi.tgl_order)', $tahun);
    $this->db->where('tbl_transaksi.status_bayar', 1);
    
    $this->db->group_by('tbl_barang.id_barang');
    $this->db->order_by('tbl_barang.nama_barang', 'ASC');
    
    return $this->db->get()->result();
}

}

/* End of file M_laporan.php */
