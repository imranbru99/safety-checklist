@extends('layouts.app')
@section('title', 'Drifthouse')
@section('meta_description', 'Safety Checklist at Drifthouse is how a Bangkok plant opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Bangkok · Manufacturing</p>
<h1>Safety Checklist</h1>
<p>Safety Checklist at Drifthouse is how a Bangkok plant opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Drifthouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Drifthouse keeps</h2>
<p class="lede">These six books are the operating record for Safety Checklist. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Safety Checklist</h3><p>Checklist, Site, Checked at, Machine</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Safety Checklist</h3><p>Account, Contact, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Drifthouse</h3><p>Payer, Issued, Net, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Role title, Shift, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Safety Checklist</h3><p>Item, Supplier SKU, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Drifthouse</h3><p>Witness, Minutes, Next step, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Drifthouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@safety-checklist.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@safety-checklist.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
