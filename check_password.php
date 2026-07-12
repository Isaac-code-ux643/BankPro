<?php
$hash = '$2b$12$NWWlZSdM72/YT1hmxoa4ke/ztHMKht0g6thYUtIHduQtMf3.gWcjC';
$tests = ['admin','password','1234','bankpro','admin123','admin1234','motdepasse','Admin','adminpass','bankpro123','123456'];
foreach ($tests as $test) {
    echo $test . ':' . (password_verify($test, $hash) ? 'OK' : 'NO') . PHP_EOL;
}
