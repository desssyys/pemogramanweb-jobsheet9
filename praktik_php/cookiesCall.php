<?php
if (isset($_COOKIE['user'])) {
    echo $_COOKIE['user'];
} else {
    echo "Cookie 'user' belum dibuat atau sudah kedaluwarsa.";
}
?>