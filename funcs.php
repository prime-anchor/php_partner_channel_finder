<?php
//共通に使う関数を記述
//XSS対応（ echoする場所で使用！それ以外はNG ）

// DB接続関数
function db_conn() {

    // データベース接続情報
    $db_name = 'gs_db_class';
    $db_host = 'localhost';
    $db_id   = 'root';
    $db_pw   = '';

    // DB接続
    try {
        $server_info = 'mysql:dbname=' . $db_name
                     . ';charset=utf8mb4;host=' . $db_host;

        $pdo = new PDO($server_info, $db_id, $db_pw);

        return $pdo;

    } catch (PDOException $e) {
    error_log($e->getMessage());
    exit('接続テスト02: ' . $e->getCode());
}
}
