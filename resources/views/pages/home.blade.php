@extends('layouts.app')
@section('title', 'Grovemill')
@section('meta_description', 'Grovemill\'s Quote Hotel is the hospitality record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lagos · Hospitality</p>
<h1>Quote Hotel</h1>
<p>Grovemill\'s Quote Hotel is the hospitality record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Grovemill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Grovemill keeps</h2>
<p class="lede">These six books are the operating record for Quote Hotel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Quote Hotel</h3><p>Folio, Room, Arrive, Follow up</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Quote Hotel</h3><p>Guest, Folio, Nights, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Grovemill</h3><p>Money record, Due, Money state, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lagos</h3><p>Person, Phone, Hired, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Quote Hotel</h3><p>Supplier, Last cost, Next delivery, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Grovemill</h3><p>Entry, Follow up, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Grovemill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@quote-hotel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@quote-hotel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
