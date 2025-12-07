<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Sistem Rekomendasi Mineral Water'; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0d1117;
            color: #e0e0e0;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background-color: #161b22;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            margin-bottom: 30px;
        }

        header h1 {
            text-align: center;
            color: #2196F3;
            font-size: 2rem;
            margin-bottom: 15px;
        }

        nav {
            background-color: #1c2128;
            padding: 10px 0;
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 30px;
        }

        nav ul li a {
            color: #e0e0e0;
            text-decoration: none;
            padding: 10px 20px;
            display: block;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        nav ul li a:hover {
            background-color: #2196F3;
            color: #fff;
        }

        nav ul li a.active {
            background-color: #2196F3;
            color: #fff;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #0d3a2e;
            color: #7ec9a8;
            border: 1px solid #2196F3;
        }

        .alert-error {
            background-color: #5d1616;
            color: #ef9a9a;
            border: 1px solid #f44336;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .btn-primary {
            background-color: #2196F3;
            color: white;
        }

        .btn-primary:hover {
            background-color: #1976D2;
        }

        .btn-danger {
            background-color: #f44336;
            color: white;
        }

        .btn-danger:hover {
            background-color: #da190b;
        }

        .btn-secondary {
            background-color: #666;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #555;
        }

        .btn-warning {
            background-color: #ff9800;
            color: white;
        }

        .btn-warning:hover {
            background-color: #e68900;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        table {
            width: 100%;
            background-color: #161b22;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        }

        table thead {
            background-color: #2196F3;
            color: white;
        }

        table th,
        table td {
            padding: 15px;
            text-align: left;
        }

        table tbody tr {
            border-bottom: 1px solid #30363d;
        }

        table tbody tr:hover {
            background-color: #1c2128;
        }

        table tbody tr:last-child {
            border-bottom: none;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #b0b0b0;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            background-color: #1c2128;
            border: 1px solid #30363d;
            border-radius: 5px;
            color: #e0e0e0;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            border-color: #2196F3;
            background-color: #21262d;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        select.form-control {
            cursor: pointer;
        }

        .card {
            background-color: #161b22;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            margin-bottom: 20px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #30363d;
        }

        .card-header h2 {
            color: #2196F3;
            font-size: 1.5rem;
        }

        footer {
            background-color: #161b22;
            padding: 20px 0;
            text-align: center;
            margin-top: 50px;
            color: #888;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-warning {
            background-color: #ff9800;
            color: white;
        }

        .badge-danger {
            background-color: #f44336;
            color: white;
        }

        .action-links {
            display: flex;
            gap: 10px;
        }

        .empty-state {
            text-align: center;
            padding: 50px;
            color: #888;
        }

        .empty-state h3 {
            margin-bottom: 15px;
            color: #999;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .dashboard-card {
            background-color: #161b22;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .dashboard-card h3 {
            color: #2196F3;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        .dashboard-card p {
            color: #b0b0b0;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                gap: 10px;
            }

            .card-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            table {
                font-size: 12px;
            }

            table th,
            table td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>Sistem Rekomendasi Mineral Water Indonesia</h1>
            <nav>
                <ul>
                    <li><a href="index.php" class="<?php echo (!isset($_GET['controller']) || $_GET['controller'] == 'home') ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="index.php?controller=brand&action=index" class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'brand') ? 'active' : ''; ?>">Brands</a></li>
                    <li><a href="index.php?controller=product&action=index" class="<?php echo (isset($_GET['controller']) && $_GET['controller'] == 'product') ? 'active' : ''; ?>">Products</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <main class="container">

