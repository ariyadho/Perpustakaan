<?php

if (! function_exists('catat_aktivitas')) {
    function catat_aktivitas(string $aksi, string $keterangan = ''): void
    {
        $db      = \Config\Database::connect();
        $request = \Config\Services::request();
        $session = session();

        $db->table('activity_logs')->insert([
            'user_id'    => $session->get('user_id'),
            'username'   => $session->get('username') ?? 'Tamu',
            'aksi'       => $aksi,
            'keterangan' => $keterangan,
            'ip_address' => $request->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}