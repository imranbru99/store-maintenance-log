@extends('layouts.app')
@section('title', 'Juniperlane')
@section('meta_description', 'Store Maintenance Log at Juniperlane is how a Busan shop opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Busan · Retail</p>
<h1>Store Maintenance Log</h1>
<p>Store Maintenance Log at Juniperlane is how a Busan shop opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Juniperlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Juniperlane keeps</h2>
<p class="lede">These six books are the operating record for Store Maintenance Log. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Store Maintenance Log</h3><p>Asset, Fault, Reported, Repair cost</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Store Maintenance Log</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Juniperlane</h3><p>Money record, Payer, Paid, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Person, Role title, Review, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Store Maintenance Log</h3><p>Supplier, Supplier SKU, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Juniperlane</h3><p>Entry, Time, Location, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Juniperlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@store-maintenance-log.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@store-maintenance-log.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
