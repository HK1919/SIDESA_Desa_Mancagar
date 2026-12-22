<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="utf-8">
	<title>@yield('title', 'SIDESA Desa Mancagar - Sistem Informasi Desa')</title>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
	<meta name="csrf-token" content="{{ csrf_token() }}">

	<link rel="icon" href="{{ asset('site-assets/logoman.png') }}" type="image/x-icon"/>
	<link rel="stylesheet" href="{{ asset('vendor/bootstrap5/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('constra/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('constra/css/responsive.css') }}">
	<link rel="stylesheet" href="{{ asset('constra/css/font-awesome.min.css') }}">
	<link rel="stylesheet" href="{{ asset('constra/css/colorbox.css') }}">
	<link rel="stylesheet" href="{{ asset('constra/css/sidesa-modern.css') }}?v={{ filemtime(public_path('constra/css/sidesa-modern.css')) }}">

	@stack('styles')
</head>

<body>
	<a href="#main-content" class="sidesa-skip-link">Lewati ke konten utama</a>

	<div class="body-inner">
		@include('constra_template.partial.header')

		<main id="main-content" tabindex="-1">
			@yield('content')
		</main>

		@include('constra_template.partial.footer')

		<script type="text/javascript" src="{{ asset('constra/js/jquery.js') }}"></script>
		<script type="text/javascript" src="{{ asset('vendor/bootstrap5/bootstrap.bundle.min.js') }}"></script>
		<script type="text/javascript" src="{{ asset('constra/js/jquery.colorbox.js') }}"></script>
		<script type="text/javascript" src="{{ asset('constra/js/isotope.js') }}"></script>
		<script type="text/javascript" src="{{ asset('constra/js/ini.isotope.js') }}"></script>
		<script type="text/javascript" src="{{ asset('constra/js/custom.js') }}?v={{ filemtime(public_path('constra/js/custom.js')) }}"></script>
		<script type="text/javascript" src="{{ asset('constra/js/owl.carousel.min.js') }}"></script>

		@stack('script')

		@include('chatbot.widget')
	</div>
</body>

</html>
