<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Rajaongkir extends CI_Controller
{
	private $api_key = 'toNifCaNc21ceb788803b5b3m11DCcmA';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_admin');
	}

	public function provinsi()
	{
		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/destination/province",
			CURLOPT_SSL_VERIFYHOST => 0,
			CURLOPT_SSL_VERIFYPEER => 0,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "GET",
			CURLOPT_HTTPHEADER => array(
				"key: $this->api_key"
			),
		));

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
			echo "cURL Error #:" . $err;
		} else {
			echo '<pre>';
			print_r($response);
			echo '</pre>';
			$array_response = json_decode($response, true);
			if (isset($array_response['data'])) {
				$data_provinsi = $array_response['data'];
				usort($data_provinsi, function($a, $b) {
					return strcmp($a['name'], $b['name']);
				});
				echo "<option value=''>--Pilih Provinsi--</option>";
				foreach ($data_provinsi as $key => $value) {
					echo "<option value='" . $value['name'] . "' id_provinsi='" . $value['id'] . "'>" . $value['name'] . "</option>";
				}
			} else {
				echo "<option value=''>Data provinsi tidak ditemukan</option>";
			}
		}
	}

	public function kota()
	{
		$id_provinsi_terpilih = $this->input->post('id_provinsi'); 
	
		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/destination/city/" . $id_provinsi_terpilih,
			CURLOPT_SSL_VERIFYHOST => 0,
			CURLOPT_SSL_VERIFYPEER => 0,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "GET",
			CURLOPT_HTTPHEADER => array(
				"key: $this->api_key"
			),
		));

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
			echo "cURL Error #:" . $err;
		} else {
			echo '<pre>';
			print_r($response);
			echo '</pre>';
		$array_response = json_decode($response, true);
		if (isset($array_response['data'])) {
			$data_kota = $array_response['data'];
			usort($data_kota, function($a, $b) {
				return strcmp($a['name'], $b['name']);
			});
			echo "<option value=''>--Pilih Kota--</option>";
			foreach ($data_kota as $key => $value) {
				echo "<option value='" . $value['name'] . "' id_kota='" . $value['id'] . "'>" . $value['name'] . "</option>";
			}
		} else {
			echo "<option value=''>Data kota tidak ditemukan</option>";
		}
		}
	}

	public function expedisi()
	{
		echo '<option value="">--Pilih Expedisi--</option>';
		echo '<option value="jne">JNE</option>';
		echo '<option value="tiki">TIKI</option>';
		echo '<option value="pos">POS Indonesia</option>';
	}

	public function paket()
	{
		$id_kota_asal = 401;
		$expedisi = $this->input->post('expedisi');
		$id_kota = $this->input->post('id_kota');
		$berat = $this->input->post('berat');

		// DEBUG: tampilkan parameter yang dikirim ke API
		echo "<pre>";
		echo "origin: " . $id_kota_asal . "\n";
		echo "destination: " . $id_kota . "\n";
		echo "weight: " . $berat . "\n";
		echo "courier: " . $expedisi . "\n";
		echo "</pre>";

		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/calculate/district/domestic-cost",
			CURLOPT_SSL_VERIFYHOST => 0,
			CURLOPT_SSL_VERIFYPEER => 0,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => "origin=" . $id_kota_asal . "&destination=" . $id_kota . "&weight=" . $berat . "&courier=" . $expedisi,
			CURLOPT_HTTPHEADER => array(
				"content-type: application/x-www-form-urlencoded",
				"key: $this->api_key"
			),
		));

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
			echo "cURL Error #:" . $err;
		} else {
			echo '<pre>';
			print_r($response);
			echo '</pre>';
		$array_response = json_decode($response, true);
		if (isset($array_response['data'])) {
			$data_paket =  $array_response['data'];
			usort($data_paket, function($a, $b) {
				return strcmp($a['service'], $b['service']);
			});
			echo "<option value=''>--Pilih Paket--</option>";
			foreach ($data_paket as $key => $value) {
				echo "<option value='" . $value['service'] . "' ongkir='" . $value['cost'] . "' estimasi='" . $value['etd'] . "'>";
				echo $value['service'] . " | Rp." . $value['cost'] . " | " . $value['etd'];
				echo "</option>";
			}
		} else {
			echo "<option value=''>Data paket tidak ditemukan</option>";
		}
		}
	}
}
