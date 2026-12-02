<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class VisitorFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if ($request->isAJAX()) {
            return;
        }

        // Ambil IP asli dari header Cloudflare (jika lewat tunnel), fallback ke getIPAddress()
        $cfIp = $request->getHeaderLine('CF-Connecting-IP');
        $ip   = filter_var($cfIp, FILTER_VALIDATE_IP) ? $cfIp : $request->getIPAddress();

        // Opsional: tambahkan kode negara dari Cloudflare (misal: ID) ke User-Agent
        $country   = $request->getHeaderLine('CF-IPCountry');
        $userAgent = (string) $request->getUserAgent()->getAgentString();
        if ($country !== '' && $country !== 'XX') {
            $userAgent = "[{$country}] " . $userAgent;
        }

        $db      = \Config\Database::connect();
        $today   = date('Y-m-d');
        $builder = $db->table('visitor_logs');

        $exists = $builder->where(['ip_address' => $ip, 'tanggal' => $today])->countAllResults();

        if ($exists === 0) {
            $builder->insert([
                'ip_address'   => $ip,
                'user_agent'   => substr($userAgent, 0, 250),
                'halaman_awal' => '/' . ltrim($request->getUri()->getPath(), '/'),
                'tanggal'      => $today,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}