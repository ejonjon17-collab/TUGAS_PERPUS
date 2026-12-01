<?
session_start();
$_SESSION = [];

//hapus cookie session {PHPSESSID}di browser
//session_destroy()hanya menghapus data session di server,
//sedangkan cookie di browser harus disimpan sendiri.
if(ini_get("session.use_cookies")){             //cek apakah session menggunakan cookie
    $p = session_get_cookie_params();           //ambil pengaturan cookie session (path domain dll)
    setcookie(
        session_name(),                         //nama cookie, biasanya PHPSESSID
        '',                                     //isi cookie dikosongkan
        time() - 42000,                         //hapus cookie dengan memberi waktu kadaluarsa di masa lalu 
        $p["path"],                             //path harus sama dengan path cookie session
        $p["domain"],                           //domain harus sama dengan domain cookie session
        $p["secure"],                           //true jika cookie hanya dikirim lewat HTTPS, false jika tidak
        $p["httponly"]                          //true jika cookie hanya bisa diakses oleh protokol HTTP, false jika bisa diakses oleh protokol lain (misal JavaScript)
    );
}

session_destroy(); //hapus data session di server
header("Location: login.php");
exit;

