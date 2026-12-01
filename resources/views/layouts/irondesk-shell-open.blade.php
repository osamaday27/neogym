<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-id-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="IronDesk — Gym management">
    <script>try{document.documentElement.dataset.idTheme=localStorage.getItem('id-theme')||'light';}catch(e){}</script>
    @include('layouts.head')
    @stack('styles')
