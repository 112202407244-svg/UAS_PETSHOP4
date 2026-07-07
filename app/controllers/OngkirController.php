<?php

class OngkirController extends Controller
{
    public function cari(): void
    {
        $keyword = trim((string) $this->input('keyword', ''));

        if ($keyword === '') {
            $this->json([
                'status' => 'error',
                'message' => 'Kata kunci pencarian wajib diisi.',
            ], 400);
        }

        $response = $this->callApi('GET', '/destination/domestic-destination', [
            'search' => $keyword,
            'limit' => 10,
            'offset' => 0,
        ]);

        if (($response['status'] ?? '') === 'error') {
            $this->json($response, 500);
        }

        $data = $response['data'] ?? [];

        $this->json([
            'status' => 'success',
            'data' => is_array($data) ? $data : [],
        ]);
    }

    public function cek(): void
    {
        $destination = trim((string) $this->input('destination', ''));
        $weight = (int) $this->input('weight', 1000);
        $courier = trim((string) $this->input('courier', 'jne:sicepat:jnt'));

        if ($destination === '') {
            $this->json([
                'status' => 'error',
                'message' => 'Tujuan pengiriman wajib dipilih.',
            ], 400);
        }

        if (RAJAONGKIR_KEY === '' || RAJAONGKIR_ORIGIN === '') {
            $this->json([
                'status' => 'error',
                'message' => 'Konfigurasi RajaOngkir belum lengkap. Isi RAJAONGKIR_KEY dan RAJAONGKIR_ORIGIN.',
            ], 500);
        }

        $response = $this->callApi('POST', '/calculate/domestic-cost', [
            'origin' => RAJAONGKIR_ORIGIN,
            'destination' => $destination,
            'weight' => max(1, $weight),
            'courier' => $courier,
            'price' => 'lowest',
        ]);

        if (($response['status'] ?? '') === 'error') {
            $this->json($response, 500);
        }

        $services = $response['data'] ?? [];

        $this->json([
            'status' => 'success',
            'data' => is_array($services) ? $services : [],
        ]);
    }

    private function callApi(string $method, string $endpoint, array $params = []): array
    {
        $url = RAJAONGKIR_BASE_URL . $endpoint;
        $curl = curl_init();

        if (strtoupper($method) === 'POST') {
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($params));
        } elseif ($params !== []) {
            $url .= '?' . http_build_query($params);
        }

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => [
                'key: ' . RAJAONGKIR_KEY,
                'Content-Type: application/x-www-form-urlencoded',
            ],
        ]);

        $result = curl_exec($curl);
        $curlError = curl_error($curl);
        $httpCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($curlError !== '') {
            return [
                'status' => 'error',
                'message' => 'cURL error: ' . $curlError,
            ];
        }

        $decoded = json_decode((string) $result, true);

        if (!is_array($decoded)) {
            return [
                'status' => 'error',
                'message' => 'Respons ongkir tidak valid.',
            ];
        }

        if ($httpCode >= 400) {
            return [
                'status' => 'error',
                'message' => $decoded['message'] ?? 'Gagal mengambil data ongkir.',
                'data' => $decoded['data'] ?? [],
            ];
        }

        return $decoded;
    }
}
