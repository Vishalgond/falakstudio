<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- CSRF Token -->
	<meta name="csrf-token" content="{{ csrf_token() }}">
	@php
	$title = (explode('/', request()->url()))[count((explode('/', request()->url()))) - 1];
	@endphp
	<title>FALAK STUDIO || {{ $title == 'localhost:7000' || $title == 'localhost:8000' ? 'Home' : strtoupper($title) }}</title>
	<!-- Fonts -->
	<link rel="dns-prefetch" href="//fonts.gstatic.com">
	<link rel="shortcut icon" href="{{asset('assets/img/favicon.png') }}" type="image/x-icon">
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900" rel="stylesheet">
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" crossorigin="anonymous" />
	<!-- Styles -->
	<link rel="stylesheet" type="text/css" href="{{asset('assets/css/app.css')}}">
	<link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">
	<link type="text/css" rel="stylesheet" href="{{asset('assets/css/app.css.map')}}">
	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
	<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.0/animate.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<!-- Option 1: Bootstrap Bundle with Popper -->
</head>
<body>