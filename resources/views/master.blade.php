<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <!-- Sweet Alert -->
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>IT-Monitoring</title>

    <style>
        .side-bar{
            background: #165f7c;
        }
        .label-hide{
            opacity: 0;
        }
        table{
            border-collapse: collapse;
        }
        .hidden {
            display: none;
        }
        .opt_select{
            color: #b8b4b4;
        }
        .scroll{
            overflow: auto;
        }
        .active{
            background: #165f7c;
        }
        .error{
            color: #ee2005;
        }
        .indexCont{
            margin-top: -18px;
            background: #1b779b;
            padding: 10px;
        }
        .btn-deactive{
            background: #155f7c;
        }
        .btn-active{
            background: #1b779b;
            font-weight: 400;
        }
        .btn-active > a{
            color: #070707;
            font-weight: 600;
        }
        .tab-layout{
            width: 150px;
            text-align: center;
            padding: 10px;
            border-top-left-radius: 5px;
            border-top-right-radius: 5px;
            color: #fff;
        }
        .action_tab{
            background: #155f7c;
        }
        .action_tab > li{
            padding: 15px;
            color: #fff;
        }
        .action_tab > li:hover{
            background: #1b779b;
            padding-left: 10%;
            color: #070707;
            cursor: pointer;
        }
        .action_tab > li > a{
            display: block;
            text-decoration: none;
        }
        .custom_main_tab > li{
            display: inline-block;
        }
        .custom_main_tab > li > a{
            display: block;
            text-decoration: none;
        }
        .nav-cont{
            margin-top: 10px;
            background: #155f7c;
            padding: 10px;
            margin-bottom: -3px;
            color: #fff;
            border-top-left-radius: 5px;
            border-top-right-radius: 5px;
        }
        .nav-header{
            font-size: 16px;
            font-weight: 400;
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
        }

        .front-header{
            font-size: 30px;
            font-weight: 400;
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
        }

        /* ===== Fixed Footer ===== */
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            color: #6b7280;
            box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.04);
        }

        footer span {
            font-weight: 600;
            color: #2563eb;
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>