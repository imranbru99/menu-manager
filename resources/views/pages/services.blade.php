@extends('layouts.app')
@section('title', 'Menu Manager')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>In Busan, Fableworks runs Menu Manager as the daily book of the kitchen, from the first quote to the paid invoice.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Menu Manager</h3><p>Dish, Course, Menu price, Prep minutes</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Menu Manager</h3><p>Guest, Favourite dish, Usual covers, House account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fableworks</h3><p>Money record, Issued, Method, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Person, Hourly rate, Phone, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Menu Manager</h3><p>Supplier, Pack quantity, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fableworks</h3><p>Entry, Owner, Closed, Severity</p></div></a></div>
</div></section>
@endsection
