<?php

namespace App\Models;

use Illuminate\Support\Facades\Crypt;
use DateTime;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Log;
use Session;

class fungsi extends Model
{
    use HasFactory;



    public static function bersihkanInput($input)
    {
        $input = str_replace("\xEF\xBB\xBF", '', $input);
        $input = trim($input);
        $input = strip_tags($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');

        return $input;
    }

    public static function bersihkanInputMobileApps($input)
    {
        // Hapus karakter BOM (Byte Order Mark) yang tersembunyi
        $input = str_replace("\xEF\xBB\xBF", '', $input);

        // Trim untuk menghapus spasi di awal dan akhir
        $input = trim($input);

        // Hapus tag HTML yang tidak diperlukan
        $input = strip_tags($input);

        // Mencegah XSS dengan encoding karakter spesial
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');

        // Hapus kode JavaScript berbahaya
        $input = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $input);

        // Hapus karakter non-UTF8 yang tidak diperlukan
        $input = preg_replace('/[^\PC\s]/u', '', $input);

        // Mencegah SQL Injection dasar dengan addslashes()
        $input = addslashes($input);

        // Hapus karakter yang berpotensi berbahaya seperti `eval()` atau `base64_decode`
        $input = preg_replace('/(eval|base64_decode|exec|system|shell_exec|passthru|proc_open|popen)/i', '', $input);

        return $input;
    }

    public static function bersihkanTanggal($tanggal)
    {
        $tanggal = strip_tags($tanggal);
        $bersihkanSpasi = trim($tanggal);
        $a = str_replace('-', '', $bersihkanSpasi);
        $b = str_replace(':', '', $a);
        $c = str_replace(' ', '', $b);

        return $c;
    }

    public static function bersihkanInputMoney($input)
    {
        // Hilangkan tag HTML
        $input = strip_tags($input);

        // Hilangkan spasi di awal & akhir
        $input = trim($input);

        // Hilangkan pemisah ribuan (titik) tetapi biarkan koma atau titik desimal
        $input = str_replace('.', '', $input);

        // Pastikan hanya angka dan koma/titik desimal yang tersisa
        $input = preg_replace('/[^0-9.,]/', '', $input);

        return $input;
    }

    public static function bersihkanSpasi($input)
    {
        $input = strip_tags($input);
        $input = trim($input);
        $input = str_replace(' ', '', $input);
        return preg_replace('#<script(.*?)>(.*?)</script>#is', '', $input);
    }
    public static function bersihkanDomain($input)
    {
        $input = strip_tags($input);
        $input = trim($input);
        $input = str_replace('https://', '', $input);
        $input = str_replace('www', '', $input);
        $input = str_replace('/', '', $input);
        return preg_replace('#<script(.*?)>(.*?)</script>#is', '', $input);
    }

    public static function bersihkanInputRekening($input)
    {
        // Hapus tag HTML
        $input = strip_tags($input);

        // Hilangkan spasi di awal & akhir
        $input = trim($input);

        // Hilangkan karakter yang tidak diperlukan
        $input = str_replace(['.', '-', '(', ')', '+', '/'], '', $input);

        // Pastikan hanya angka yang tersisa
        $input = preg_replace('/[^0-9]/', '', $input);

        return $input;
    }

    public static function randomString($panjangString)
    {
        $pool = '123456789ABCDEFGHIJKLMNPRSTUVWXYZ';
        $random = substr(str_shuffle(str_repeat($pool, 5)), 0, $panjangString);
        return $random;
    }

    public static function secureData($string, $action = 'E')
    {
        $secret_key = 'Sean';
        $secret_iv = 'Faezyatama';

        $output = false;
        $encrypt_method = "AES-256-CBC";
        $key = hash('sha256', $secret_key);
        $iv = substr(hash('sha256', $secret_iv), 0, 16);

        if ($action == 'E') {
            $output = base64_encode(openssl_encrypt($string, $encrypt_method, $key, 0, $iv));
        } else if ($action == 'D') {
            $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        }

        return $output;
    }

    public static function getValueFromKey($key)
    {
        try {
            $cek = DB::table('apps_settings')
                ->where('kataKunci', $key)
                ->first();

            return $cek->nilai;
        } catch (Exception $e) {
            return '';
        }
    }

    public static function sendWhatsapp($hplama, $pesan)
    {
        try {
            //TRIM NOMOR HP / HILANGKAN SPASI
            $trim = str_replace(' ', '', $hplama);
            $hpbersih2 = str_replace('-', '', $trim);
            $hpbersih = str_replace('+', '', $hpbersih2);

            //cek nomor depannya
            $hpcek = substr($hpbersih, 0, 2);

            if ($hpcek == '62') {
                $hpfinal = '+' . $hpbersih;
            } elseif ($hpcek == '08') {
                $hplamaxx = substr($hpbersih, 1);
                $hpfinal = '+62' . $hplamaxx;
            } else {
                $hpfinal = $hpbersih2;
            }
            //BERSIHKAN NOMOR END

            $hpfinal = str_replace('+', '', $hpfinal);

            $url = fungsi::getValueFromKey('whatsappUrl') . '/api/sendText';
            $sesID = fungsi::getValueFromKey('whatsappApi');


            $data = array(
                "chatId" => $hpfinal . '@c.us',
                "text"    => $pesan,
                "session" => $sesID
            );
            $data_string = json_encode($data);
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_VERBOSE, 0);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Api Aplikasi Core');
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                array(
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($data_string)
                )
            );
            $data = curl_exec($ch);
            curl_close($ch);
            $js = json_decode($data);

            return true;
        } catch (Exception $e) {
            return false;
        }
    }


    public static function bersihkanNomorHP($nomorHP)
    {
        $nomorHP = strip_tags($nomorHP);
        $tujuan1 = str_replace(' ', '', $nomorHP);
        $tujuan2 = str_replace('-', '', $tujuan1);
        $tujuan = str_replace('+62', '0', $tujuan2);

        return $tujuan;
    }

    public static function bersihkanNomorHPuntukWhatsapp($hplama)
    {
        //TRIM NOMOR HP / HILANGKAN SPASI
        $hplama = strip_tags($hplama);

        $trim = str_replace(' ', '', $hplama);
        $hpbersih2 = str_replace('-', '', $trim);
        $hpbersih = str_replace('+', '', $hpbersih2);

        //cek nomor depannya
        $hpcek = substr($hpbersih, 0, 2);

        if ($hpcek == '62') {
            $hpfinal = '+' . $hpbersih;
        } elseif ($hpcek == '08') {
            $hplamaxx = substr($hpbersih, 1);
            $hpfinal = '+62' . $hplamaxx;
        } else {
            $hpfinal = $hpbersih2;
        }
        //BERSIHKAN NOMOR END

        $hpfinal = str_replace('+', '', $hpfinal);
        return $hpfinal;
    }
    public static function validasi10Detik($parameter)
    {
        $time = time();
        $fitTime = substr($time, 0, -1);
        $result = md5($parameter . $fitTime);

        return $result;
    }
    public static function validasi100Detik($parameter)
    {
        $time = time();
        $fitTime = substr($time, 0, -2);
        $result = md5($parameter . $fitTime);

        return $result;
    }
    public static function buatRequestDoubleProtect($parameter)
    {

        $cek = DB::table('zlog_double_protect')
            ->insert([
                'request' => $parameter
            ]);
        return $cek;
    }



    public static function selisihAntara2Date($dateAwal, $dateAkhir)
    {
        $date1 = new DateTime($dateAwal);
        $date2 = new DateTime($dateAkhir);
        $diff = $date2->diff($date1);
        $hours = $diff->h;
        $hours = $hours + ($diff->days * 24);

        return $hours;
    }
    public static function selisihBulanAntara2Date($dateAwal, $dateAkhir)
    {
        $date1 = new DateTime($dateAwal);
        $date2 = new DateTime($dateAkhir);
        $diff = $date2->diff($date1);
        $month = $diff->m;
        return $month;
    }
    public static function selisihHariAntara2Date($dateAwal, $dateAkhir)
    {
        $date1 = new DateTime($dateAwal);
        $date2 = new DateTime($dateAkhir);
        $diff = $date2->diff($date1);
        $day = $diff->d;
        return $day;
    }

    public static function getSameDayNextMonth(DateTime $startDate, $numberOfMonthsToAdd = 1)
    {
        $startDateDay = (int) $startDate->format('j');
        $startDateMonth = (int) $startDate->format('n');
        $startDateYear = (int) $startDate->format('Y');

        $numberOfYearsToAdd = floor(($startDateMonth + $numberOfMonthsToAdd) / 12);
        if ((($startDateMonth + $numberOfMonthsToAdd) % 12) === 0) {
            $numberOfYearsToAdd--;
        }
        $year = $startDateYear + $numberOfYearsToAdd;

        $month = ($startDateMonth + $numberOfMonthsToAdd) % 12;
        if ($month === 0) {
            $month = 12;
        }
        $month = sprintf('%02s', $month);

        $numberOfDaysInMonth = (new DateTime("$year-$month-01"))->format('t');
        $day = $startDateDay;
        if ($startDateDay > $numberOfDaysInMonth) {
            $day = $numberOfDaysInMonth;
        }
        $day = sprintf('%02s', $day);

        return new DateTime("$year-$month-$day");
    }

    public static function sisipkanNol($nilai, $panjang)
    {
        $kembali = '';
        for ($i = 0; $i < ($panjang - strlen($nilai)); $i++) {
            $kembali .= '0';
        }
        return $kembali . $nilai;
    }

    public static function convertTime12to24($time12HourFormat)
    {
        $dateTime = new DateTime($time12HourFormat);
        $time24HourFormat = $dateTime->format('H:i');
        return $time24HourFormat;
    }

    public static function intHari($date)
    {
        $timestamp = strtotime($date);
        // Mendapatkan nilai integer hari dari timestamp (0 untuk Minggu, 1 untuk Senin, dst.)
        $dayOfWeekInt = date('w', $timestamp);
        // Menampilkan nilai integer hari

        if ($dayOfWeekInt == 0) {
            $dayOfWeekInt = 7;
        } else  if ($dayOfWeekInt == 1) {
            $dayOfWeekInt = '';
        }
        return $dayOfWeekInt;
    }

 
    public static function getHari($tanggal)
    {
        // Mengubah tanggal menjadi format Unix timestamp
        $timestamp = strtotime($tanggal);

        // Daftar nama hari dalam bahasa Indonesia
        $namaHari = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu'
        ];

        // Mendapatkan nama hari dalam bahasa Inggris
        $hariInggris = date('l', $timestamp);

        // Mengembalikan nama hari dalam bahasa Indonesia
        return $namaHari[$hariInggris];
    }

    public static function cekKekuatanPassword($password)
    {
        // Panjang minimal 6 karakter
        if (strlen($password) < 6) {
            return "Password terlalu pendek, minimal 6 karakter.";
        }

        // Harus mengandung huruf kecil
        if (!preg_match('/[a-z]/', $password)) {
            return "Password harus mengandung setidaknya satu huruf kecil.";
        }

        // Harus mengandung huruf besar
        if (!preg_match('/[A-Z]/', $password)) {
            return "Password harus mengandung setidaknya satu huruf besar.";
        }

        // Harus mengandung angka
        if (!preg_match('/[0-9]/', $password)) {
            return "Password harus mengandung setidaknya satu angka.";
        }

        return "";
    }
}
