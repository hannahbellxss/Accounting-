@props([
    'metaTitle', 'title', 'currency'
])

<head>
    @stack('head_start')

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8; charset=ISO-8859-1"/>

    <title>{!! ! empty($metaTitle) ? $metaTitle : $title !!} - @setting('company.name')</title>

    <base href="{{ config('app.url') . '/' }}">

    <x-layouts.pwa.head />

    <link rel="stylesheet" href="{{ asset('public/css/custom_loading.css?v=' . version('short')) }}" type="text/css">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('public/img/favicon.ico') }}" type="image/png">

    <!--Icons-->
    <script>
        if (document.fonts) {
            document.documentElement.classList.add('admin-page-pending');
        }
    </script>
    <style>
        .admin-page-pending body {
            opacity: 0;
            visibility: hidden;
        }

        .admin-page-pending::after {
            content: "";
            position: fixed;
            inset: 0;
            margin: auto;
            z-index: 100;
            width: 2.5rem;
            height: 2.5rem;
            box-sizing: border-box;
            border: 3px solid #dce9d4;
            border-top-color: #6ea152;
            border-radius: 50%;
            animation: admin-page-spin 0.75s linear infinite;
            pointer-events: none;
        }

        @keyframes admin-page-spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .admin-page-pending::after {
                animation: none;
            }
        }

        .admin-icons-regular-unavailable .material-icons,
        .admin-icons-regular-unavailable .material-icons-outlined.active,
        .admin-icons-outlined-unavailable .material-icons-outlined:not(.active) {
            visibility: hidden;
            inline-size: 1em;
            max-inline-size: 1em;
            flex-shrink: 0;
            overflow: hidden;
        }
    </style>
    <link rel="preload" href="{{ asset('public/css/fonts/material-icons/Regular/MaterialIcons-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('public/css/fonts/material-icons/Outlined/MaterialIconsOutlined-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('public/css/fonts/material-icons/style.css?v=' . version('short')) }}" type="text/css">

     <!-- Font -->
    <link rel="preload" href="{{ asset('public/vendor/quicksand/fonts/Regular/Quicksand-Regular.woff') }}" as="font" type="font/woff" crossorigin>
    <link rel="stylesheet" href="{{ asset('public/vendor/quicksand/css/quicksand.css?v=' . version('short')) }}" type="text/css">

    <!-- Css -->
    <link rel="stylesheet" href="{{ asset('public/css//third_party/swiper-bundle.min.css?v=' . version('short')) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('public/css//third_party/vue-html-editor.css?v=' . version('short')) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('public/css/element.css?v=' . version('short')) }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('public/css/app.css?v=' . version('short')) }}" type="text/css">

    @stack('css')

    @stack('stylesheet')

    @livewireStyles

    <script type="text/javascript"><!--
        var url = '{{ url("/" . company_id()) }}';
        var app_url = '{{ config("app.url") }}';
        var aka_currency = {!! !empty($currency) ? $currency : 'false' !!};
        var all_currencies = {!! !empty($currencies) ? $currencies : '[]' !!};
    //--></script>

    <x-script.exceptions.trackers />

    @stack('js')

    <script type="text/javascript"><!--
        window.Laravel = <?php echo json_encode([
            'csrfToken' => csrf_token(),
        ]); ?>;

        var flash_notification = {!! (session()->has('flash_notification')) ? json_encode(session()->get('flash_notification')) : 'false' !!};
    //--></script>

    {{ session()->forget('flash_notification') }}

    @stack('scripts')

    @stack('head_end')
</head>
