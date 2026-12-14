{{-- resources/views/layouts/print.blade.php --}}
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Cetak')</title>
    @stack('fonts')
    <style>
        @page {
            size: @yield('size', '148mm 210mm')

            ;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            background: #888;
        }

        .page {
            position: relative;
            overflow: hidden;
            width: var(--w);
            height: var(--h);
            margin: 8mm auto;
            background: #fff;
            break-after: page;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .page:last-child {
            break-after: auto;
        }

        .page>.bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        .t {
            position: absolute;
            margin: 0;
            line-height: 1.2;
        }

        /* t = teks */
        .no-print {
            position: fixed;
            top: 8px;
            right: 8px;
        }

        @media print {

            html,
            body {
                background: none;
            }

            .page {
                margin: 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <button class="no-print" onclick="window.print()">Cetak</button>
    @yield('content')
</body>

</html>
