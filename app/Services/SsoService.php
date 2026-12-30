<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SsoService
{
    private string $baseUrl;
    private string $devId;
    private string $xToken;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.sso.base_url'), '/');
        $this->devId   = (string) config('services.sso.dev_id');
        $this->xToken  = (string) config('services.sso.x_token');
    }

    /**
     * Cek apakah mode bypass/mock aktif di .env (SSO_MOCK=true)
     */
    private function isMockEnabled(): bool
    {
        return filter_var(env('SSO_MOCK', false), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Data dummy sementara saat server SSO UNUJA sedang down (521/523)
     */
    private function mockFetchData(array $payload): array
    {
        $filter = $payload['filter'] ?? '';
        $search = isset($payload['search']) ? trim((string) $payload['search']) : null;

        if ($filter === 'mahasiswa') {
            $nim = $search ?: '2321300001';

            // Pada mode mock, hanya izinkan format NIM numerik (cegah ID staf/dosen lolos)
            if (! preg_match('/^\d+$/', $nim)) {
                return [
                    'success' => true,
                    'data'    => ['data' => []],
                ];
            }

            $kodeProdi = strlen($nim) >= 5 ? substr($nim, 2, 3) : '';
            $prodiMock = match ($kodeProdi) {
                '213'   => 'Teknik Elektro',
                '214'   => 'Teknik Informatika',
                '215'   => 'Teknologi Informasi',
                default => 'Teknik Informatika',
            };
            $angkatanMock = strlen($nim) >= 2 ? '20' . substr($nim, 0, 2) : '2023';

            return [
                'success' => true,
                'data'    => [
                    'data' => [
                        [
                            'nim'          => $nim,
                            'id_penduduk'  => $nim,
                            'nama'         => "Mahasiswa Dummy ({$nim})",
                            'nama_lengkap' => "Mahasiswa Dummy ({$nim})",
                            'id_fakultas'  => 'FT',
                            'fakultas'     => 'Fakultas Teknik',
                            'prodi'        => $prodiMock,
                            'tahun_masuk'  => $angkatanMock,
                        ],
                    ],
                ],
            ];
        }

        if ($filter === 'dosen') {
            $dosenList = [
                [
                    'id_penduduk'  => 'DOS-FT-01',
                    'nidn'         => '0701018501',
                    'nama'         => 'Pembina Dummy FT',
                    'nama_lengkap' => 'Pembina Dummy FT',
                    'id_fakultas'  => 'FT',
                    'fakultas'     => 'Fakultas Teknik',
                ],
                [
                    'id_penduduk'  => 'DEK-FT-01',
                    'nidn'         => '0701018001',
                    'nama'         => 'Dekan Dummy FT',
                    'nama_lengkap' => 'Dekan Dummy FT',
                    'id_fakultas'  => 'FT',
                    'fakultas'     => 'Fakultas Teknik',
                ],
            ];

            if ($search) {
                $matched = array_values(array_filter(
                    $dosenList,
                    fn ($d) => str_contains(strtolower($d['id_penduduk']), strtolower($search))
                        || str_contains(strtolower($d['nama']), strtolower($search))
                ));

                // Jika mencari ID dosen lain di luar seeder, tetap buatkan dummy agar tidak 404
                if (empty($matched)) {
                    $matched = [[
                        'id_penduduk'  => $search,
                        'nidn'         => '0700000000',
                        'nama'         => "Dosen Dummy ({$search})",
                        'nama_lengkap' => "Dosen Dummy ({$search})",
                        'id_fakultas'  => 'FT',
                        'fakultas'     => 'Fakultas Teknik',
                    ]];
                }

                $dosenList = $matched;
            }

            return [
                'success' => true,
                'data'    => [
                    'data' => $dosenList,
                ],
            ];
        }

        return [
            'success' => true,
            'data'    => ['data' => []],
        ];
    }

    /**
     * Ambil URL data (yang sudah berisi token 32 karakter) dan cache selama 5.5 jam.
     */
    private function getDataUrl(): string
    {
        return Cache::remember('sso_unuja_data_url', now()->addMinutes(330), function () {
            $response = Http::acceptJson()
                ->asJson()
                ->timeout(10)
                ->post("{$this->baseUrl}/portal/data/authorize", [
                    'X-Token' => $this->xToken,
                    'dev_id'  => $this->devId,
                ]);

            if (! $response->successful() || ! $response->json('success')) {
                throw new RuntimeException('Gagal authorize ke SSO: ' . $response->body());
            }

            return $response->json('data.info.urls.data');
        });
    }

    /**
     * Request generik ke endpoint /portal/data/data/{token}
     */
    public function fetchData(array $payload): array
    {
        if ($this->isMockEnabled()) {
            return $this->mockFetchData($payload);
        }

        $url = $this->getDataUrl();

        $response = Http::withHeaders([
            'X-Token'    => $this->xToken,
            'Accept'     => 'application/json',
            'User-Agent' => 'SIPENGKO-Backend',
        ])->asJson()->timeout(15)->post($url, $payload);

        // Jika token kebetulan expired/invalid (401/404), hapus cache dan coba 1x lagi
        if (in_array($response->status(), [401, 404])) {
            Cache::forget('sso_unuja_data_url');
            $url = $this->getDataUrl();

            $response = Http::withHeaders([
                'X-Token'    => $this->xToken,
                'Accept'     => 'application/json',
                'User-Agent' => 'SIPENGKO-Backend',
            ])->asJson()->timeout(15)->post($url, $payload);
        }

        if (! $response->successful()) {
            throw new RuntimeException('Gagal mengambil data SSO: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Cek & cari mahasiswa berdasarkan NIM atau Nama (opsional filter tahun_masuk)
     */
    public function getMahasiswa(?string $search = null, ?string $tahunMasuk = null, string $pagination = 'on'): array
    {
        $payload = [
            'filter'     => 'mahasiswa',
            'pagination' => $pagination,
        ];

        if ($search) {
            $payload['search'] = $search;
        }

        $result = $this->fetchData($payload);

        // Jika ingin filter angkatan di sisi Laravel (contoh: '2023')
        if ($tahunMasuk && isset($result['data']['data'])) {
            $result['data']['data'] = array_values(array_filter(
                $result['data']['data'],
                fn ($mhs) => isset($mhs['tahun_masuk']) && str_starts_with((string) $mhs['tahun_masuk'], $tahunMasuk)
            ));
        }

        return $result;
    }

    /**
     * Cari data dosen untuk mapping Pembina / Dekan
     */
    public function getDosen(?string $search = null): array
    {
        $payload = [
            'filter'     => 'dosen',
            'pagination' => 'on',
        ];

        if ($search) {
            $payload['search'] = $search;
        }

        return $this->fetchData($payload);
    }
}
