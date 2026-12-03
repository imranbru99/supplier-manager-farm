@extends('layouts.app')
@section('title', 'Copperpost')
@section('meta_description', 'Copperpost keeps Supplier Manager Farm on one screen so a agriculture team in Dhaka can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dhaka · Agriculture</p>
<h1>Supplier Manager Farm</h1>
<p>Copperpost keeps Supplier Manager Farm on one screen so a agriculture team in Dhaka can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Copperpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Copperpost keeps</h2>
<p class="lede">These six books are the operating record for Supplier Manager Farm. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Supplier Manager Farm</h3><p>Field, Crop or herd, Irrigated, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Supplier Manager Farm</h3><p>Account, Contact, Credit ok, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Copperpost</h3><p>Money record, Payer, Paid, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dhaka</h3><p>Person, Role title, Review, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Supplier Manager Farm</h3><p>Supplier, Supplier SKU, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Copperpost</h3><p>Entry, Time, Location, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Copperpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@supplier-manager-farm.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@supplier-manager-farm.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
