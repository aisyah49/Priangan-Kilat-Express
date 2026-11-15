<?php

namespace App\Logika;

class Telepon
{
    public static function rapikan($nomor)
    {
        $n = trim($nomor);
        $n = str_replace([' ', '-', '.', '(', ')'], '', $n);

        if (substr($n, 0, 3) == '+62') {
            return '0' . substr($n, 3);
        }
        if (substr($n, 0, 2) == '62') {
            return '0' . substr($n, 2);
        }
        return $n;
    }

    public static function cekError($nomor)
    {
        if (preg_match('/[A-Za-z]/', $nomor)) {
            return 'Nomor telepon hanya boleh berisi angka.';
        }
        $n = self::rapikan($nomor);
        
        if (strlen($n) < 10) {
            return 'Nomor telepon minimal 10 digit.';
        }
        if (strlen($n) > 15) {
            return 'Nomor telepon maksimal 15 digit.';
        }
        if (substr($n, 0, 1) != '0') {
            return 'Nomor telepon harus diawali 0, 62, atau +62.';
        }
        return null;
    }

    public static function samarkan($nomor)
    {
        $panjang = strlen($nomor);
        if ($panjang <= 7) {
            return str_repeat('*', $panjang);
        }
        return substr($nomor, 0, 4) . str_repeat('*', $panjang - 7) . substr($nomor, -3);
    }
}