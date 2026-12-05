<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP OOP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; }
        header { background: #2c3e50; color: #fff; padding: 15px 20px; }
        .layout { display: flex; min-height: 80vh; }
        nav { width: 200px; background: #34495e; padding: 15px; }
        nav a { display: block; color: #ecf0f1; text-decoration: none; padding: 10px 0; }
        nav a:hover { color: #3498db; }
        main { flex: 1; padding: 20px; background: #fff; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table.data th, table.data td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        footer { background: #2c3e50; color: #fff; text-align: center; padding: 10px; }
    </style>
</head>
<body>
<header><h1>Aplikasi Modular PHP OOP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>