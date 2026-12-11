<?php
session_start();if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));
require __DIR__.'/../app/Models/Store.php';require __DIR__.'/../app/Controllers/ShopController.php';
try{(new ShopController(new Store()))->handle();}catch(Throwable $e){http_response_code(500);echo 'Không thể kết nối cơ sở dữ liệu. Hãy import database/shop.sql và kiểm tra tài khoản MySQL trong app/Models/Store.php. Chi tiết: '.htmlspecialchars($e->getMessage());}
