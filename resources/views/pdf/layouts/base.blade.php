<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .bordered-table th, .bordered-table td {
            border: 1px solid black;
            /* text-align:center; */
        }

        .border-black{
            border: 1px solid black;
        }

        .no-border {
            border: none;
        }

        .field {
            border-bottom: 1px solid black;
            padding-bottom: 2px;
        }

        .text-small {
            font-size: 10px;
        }

        .red-line {
            text-indent: 1.5em;
        }

        .text-xs {
            font-size: 9px;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .center{
            text-align: center;
        }

        .data{
            font-weight: bold;
        }

        .bold{
            font-weight: bold;
        }

        .underline{
            text-decoration: underline;
        }
        
        .border{
            border: 1px solid black;
        }
        .page-break {
            page-break-before: always;
        }

        .break-avoid{
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .mt-10{
            margin-top: 10px;
        }

        .mb-10{
            margin-bottom: 10px;
        }

        .mt-20{
            margin-top: 20px;
        }

        .mb-20{
            margin-bottom: 20px;
        }

        .px-5{
            padding-left: 5px;
            padding-right: 5px;
        }

        .py-5{
            padding-bottom: 5px;
            padding-top: 5px;
        }

        .small-table {
            width: 100%;
            border-collapse: collapse;
        }

        .small-table th,
        .small-table td {
            padding: 2px 3px;
            font-size: 8px;
            line-height: 1.05;
            vertical-align: middle;
        }

        .small-table th {
            font-size: 7px;
            font-weight: bold;
        }

        .small-table thead {
            display: table-header-group;
        }

        .small-table tr {
            page-break-inside: avoid;
        }
        @stack('style')  
    </style>
</head>
<body>
    @yield('content')  
</body>
</html>