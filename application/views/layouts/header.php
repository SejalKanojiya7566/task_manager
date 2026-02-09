<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Manager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">

    <style>
        body { background:#f5f6fa; }
        .sidebar { width:230px; min-height:100vh; background:#111827; }
        .sidebar a { color:#cbd5e1; text-decoration:none; }
        .sidebar a:hover { color:#fff; }
        .content { padding:30px; width:100%; }
        .card-box { border-radius:12px; }
    </style>
</head>
<body>

<div class="d-flex">