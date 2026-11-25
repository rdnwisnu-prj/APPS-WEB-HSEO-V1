<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('format_indo')) {
    function format_indo($date)
    {
        date_default_timezone_set('Asia/Jakarta');
        // array hari dan bulan
        $Hari = array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu");
        $Bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

        // pemisahan tahun, bulan, hari, dan waktu
        $tahun = substr($date, 0, 4);
        $bulan = substr($date, 5, 2);
        $tgl = substr($date, 8, 2);
        $waktu = substr($date, 11, 5);
        $hari = date("w", strtotime($date));
        $result = $tgl . " " . $Bulan[(int) $bulan - 1] . " " . $tahun . " " . $waktu;

        return $result;
    }

    function hitung_umur($date)
    {
        $tanggal = new DateTime($date);
        $today = new DateTime('today');
        $tahun = $today->diff($tanggal)->y;
        //  $m = $today->diff($tanggal)->m;
        //  $d = $today->diff($tanggal)->d;
        $result = $tahun . " Tahun, ";
        return $result;
    }

    // Fungsi untuk menampilkan waktu relatif (misalnya "1 menit yang lalu")
    if (!function_exists('time_ago')) {
        function time_ago($timestamp)
        {
            $time_ago = strtotime($timestamp);
            $current_time = time();
            $time_difference = $current_time - $time_ago;

            $seconds = $time_difference;
            $minutes      = round($seconds / 60);           // value 60 is seconds
            $hours        = round($seconds / 3600);         // value 3600 is 60 minutes * 60 sec
            $days         = round($seconds / 86400);        // value 86400 is 24 hours * 60 minutes * 60 sec
            $weeks        = round($seconds / 604800);       // value 604800 is 7 days * 24 hours * 60 minutes * 60 sec
            $months       = round($seconds / 2629440);      // value 2629440 is ((365+365+365+365)/4/12) * 24 hours * 60 minutes * 60 sec
            $years        = round($seconds / 31553280);     // value 31553280 is 365.25 days * 24 hours * 60 minutes * 60 sec

            if ($seconds <= 60) {
                return "Just Now";
            } else if ($minutes <= 60) {
                if ($minutes == 1) {
                    return "one minute ago";
                } else {
                    return "$minutes minutes ago";
                }
            } else if ($hours <= 24) {
                if ($hours == 1) {
                    return "an hour ago";
                } else {
                    return "$hours hours ago";
                }
            } else if ($days <= 7) {
                if ($days == 1) {
                    return "yesterday";
                } else {
                    return "$days days ago";
                }
            } else if ($weeks <= 4.3) { // 4.3 == 30/7
                if ($weeks == 1) {
                    return "a week ago";
                } else {
                    return "$weeks weeks ago";
                }
            } else if ($months <= 12) {
                if ($months == 1) {
                    return "a month ago";
                } else {
                    return "$months months ago";
                }
            } else {
                if ($years == 1) {
                    return "one year ago";
                } else {
                    return "$years years ago";
                }
            }
        }
    }
}