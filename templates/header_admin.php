<?php
// templates/header_admin.php
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sanekala FC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            overflow-x: hidden; /* Mencegah scroll horizontal saat transisi */
        }
        #wrapper {
            display: flex;
        }
        #sidebar-wrapper {
            min-height: 100vh;
            width: 280px;
            transition: margin .25s ease-out;
        }
        #sidebar-wrapper .sidebar-heading {
            padding: 0.875rem 1.25rem;
            font-size: 1.2rem;
        }
        #page-content-wrapper {
            min-width: 100vw;
            flex-grow: 1;
        }
        /* Style saat sidebar disembunyikan */
        #wrapper.sidebar-toggled #sidebar-wrapper {
            margin-left: -280px;
        }
        #wrapper.sidebar-toggled #page-content-wrapper {
            min-width: 0;
            width: 100%;
        }
        @media (min-width: 768px) {
            #sidebar-wrapper {
                margin-left: 0;
            }
            #page-content-wrapper {
                min-width: 0;
                width: 100%;
            }
            #wrapper.sidebar-toggled #sidebar-wrapper {
                margin-left: -280px;
            }
        }
    </style>
</head>
<body>
<div class="d-flex" id="wrapper">
