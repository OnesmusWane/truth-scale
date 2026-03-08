
<meta charset="utf-8">

<meta
	name="viewport"
	content="width=device-width, initial-scale=1.0"
>

<meta
	name="csrf-token"
	content="{{ csrf_token() }}"
>

<meta
	name="description"
	content="{{ $pageDescription ?? 'Truth scale' }}"
/>

<meta
	name="keywords"
	content="{{ $pageKeyWords ?? '' }}"
>

<title>{{ $pageTitle ?? 'Nees store' }}</title>

{{-- favicon --}}
<link
	rel="icon"
	href="{{ asset('assets/images/logo/favicon.ico') }}"
	type="image/png"
>

{{-- app css --}}
@if (config('app.env') == 'local')
	@vite('resources/css/app.css')
@else
	<style>
		{!! Vite::content('resources/css/app.css') !!}
	</style>
@endif
