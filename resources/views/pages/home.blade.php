@extends('layouts.app')
@section('title', 'Brighttable')
@section('meta_description', 'Taipei is where Brighttable put Lead Tracker Real Estate. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Taipei · Real estate</p>
<h1>Lead Tracker Real Estate</h1>
<p>Taipei is where Brighttable put Lead Tracker Real Estate. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Brighttable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Brighttable keeps</h2>
<p class="lede">These six books are the operating record for Lead Tracker Real Estate. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Lead Tracker Real Estate</h3><p>Property, Address, Agent, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Lead Tracker Real Estate</h3><p>Account, Contact, Customer since, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brighttable</h3><p>Reference, Approved, Money note, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Taipei</h3><p>Phone, Hired, Skill, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Lead Tracker Real Estate</h3><p>Currency, Last cost, Next delivery, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brighttable</h3><p>Location, File reference, Minutes, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Brighttable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@lead-tracker-real-estate.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@lead-tracker-real-estate.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
