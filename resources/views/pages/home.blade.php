@extends('layouts.app')
@section('title', 'Fableworks')
@section('meta_description', 'In Busan, Fableworks runs Menu Manager as the daily book of the kitchen, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Busan · Restaurant</p>
<h1>Menu Manager</h1>
<p>In Busan, Fableworks runs Menu Manager as the daily book of the kitchen, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fableworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fableworks keeps</h2>
<p class="lede">These six books are the operating record for Menu Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Menu Manager</h3><p>Dish, Course, Menu price, Prep minutes</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Menu Manager</h3><p>Guest, Favourite dish, Usual covers, House account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fableworks</h3><p>Money record, Issued, Method, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Person, Hourly rate, Phone, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Menu Manager</h3><p>Supplier, Pack quantity, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fableworks</h3><p>Entry, Owner, Closed, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fableworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@menu-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@menu-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
