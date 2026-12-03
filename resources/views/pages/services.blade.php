@extends('layouts.app')
@section('title', 'Safety Checklist')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Safety Checklist at Drifthouse is how a Bangkok plant opens the day: who is booked, what is owed, and what is running low.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Safety Checklist</h3><p>Checklist, Site, Checked at, Machine</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Safety Checklist</h3><p>Account, Contact, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Drifthouse</h3><p>Payer, Issued, Net, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Role title, Shift, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Safety Checklist</h3><p>Item, Supplier SKU, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Drifthouse</h3><p>Witness, Minutes, Next step, Extra note</p></div></a></div>
</div></section>
@endsection
