<?php
$password ="223611040"; //passord diisi di sini

// proses enkripsi password
$password_hash = password_hash( $password, PASSWORD_DEFAULT);
// menampilkan password_hash
echo $password_hash;