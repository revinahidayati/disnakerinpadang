<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiClient
{
    private string $base;
    private int $timeout;

    public function __construct()
    {
        $cfg = rtrim((string) config('services.backend_api.base_url', ''), '/');
        $this->base = $cfg !== '' ? $cfg : rtrim(url(''), '/').'/api';
        if (!str_ends_with($this->base, '/api')) {
            $this->base .= '/api';
        }
        $this->timeout = (int) config('services.backend_api.timeout', 10);
    }

    private function http()
    {
        return Http::acceptJson()->timeout($this->timeout);
    }

    private function httpJson()
    {
        return Http::acceptJson()->asJson()->timeout($this->timeout);
    }

    private function u(string $ep): string
    {
        return $this->base.'/'.ltrim($ep, '/');
    }

    /** ================= PERUSAHAAN ================ */

    public function perusahaanList(): array
    {
        // Attempt 1: /api/data (format lama)
        $r1   = $this->http()->get($this->u('data'));
        $j1   = $r1->ok() ? $r1->json() : null;
        $list = null;

        if (is_array($j1)) {
            if (array_is_list($j1)) {
                $list = $j1[0]['data'] ?? null;
            } else {
                $list = $j1['data'] ?? null;
            }
        }

        // Attempt 2: /api/perusahaan (format baru)
        if (!is_array($list)) {
            $r2 = $this->http()->get($this->u('perusahaan'));
            if ($r2->ok()) {
                $j2 = $r2->json();
                if (is_array($j2)) {
                    $list = $j2['data'] ?? (array_is_list($j2) ? ($j2[0]['data'] ?? null) : null);
                }
            }
        }

        return is_array($list) ? $list : [];
    }

    public function perusahaanShow(int|string $id): ?array
    {
        $r = $this->http()->get($this->u("perusahaan/{$id}"));
        if ($r->status() === 404) return null;
        return $r->json('data') ?? null;
    }

    public function perusahaanStore(array $payload): array
    {
        // normalisasi angka → int
        $nums = [
            'total_workers','wni_pria','wni_wanita','wna_pria','wna_wanita',
            'wni_sd','wni_smp','wni_smu','wni_d3','wni_s1','wni_s2','wni_s3',
            'wna_sd','wna_smp','wna_smu','wna_d3','wna_s1','wna_s2','wna_s3',
        ];
        foreach ($nums as $k) {
            if (array_key_exists($k, $payload)) $payload[$k] = (int) $payload[$k];
        }

        // POST /api/perusahaan (JSON)
        $r = $this->httpJson()->post($this->u('perusahaan'), $payload);
        $r->throw();
        return $r->json('data') ?? [];
    }

    public function perusahaanUpdate(int|string $id, array $payload): array
    {
        $nums = [
            'total_workers','wni_pria','wni_wanita','wna_pria','wna_wanita',
            'wni_sd','wni_smp','wni_smu','wni_d3','wni_s1','wni_s2','wni_s3',
            'wna_sd','wna_smp','wna_smu','wna_d3','wna_s1','wna_s2','wna_s3',
        ];
        foreach ($nums as $k) {
            if (array_key_exists($k, $payload)) $payload[$k] = (int) $payload[$k];
        }

        // PUT /api/perusahaan/{id} (JSON)
        $r = $this->httpJson()->put($this->u("perusahaan/{$id}"), $payload);
        $r->throw();
        return $r->json('data') ?? [];
    }

    public function perusahaanDelete(int|string $id): void
    {
        $r = $this->http()->delete($this->u("perusahaan/{$id}"));
        $r->throw();
    }

    public function changePassword(int $userId, string $current, string $new, string $confirm): array
{
    $r = $this->http()->asJson()->put($this->u("users/{$userId}/password"), [
        'current_password'       => $current,
        'password'               => $new,
        'password_confirmation'  => $confirm,
    ]);
    $r->throw();
    return $r->json();
}

}
