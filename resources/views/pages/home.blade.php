@extends('layouts.app')
@section('title', 'Quarryfield')
@section('meta_description', 'Open Quarryfield when the salon in Karachi needs Multi Salon Manager handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Karachi · Salon and wellness</p>
<h1>Multi Salon Manager</h1>
<p>Open Quarryfield when the salon in Karachi needs Multi Salon Manager handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quarryfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quarryfield keeps</h2>
<p class="lede">These six books are the operating record for Multi Salon Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Salon Manager</h3><p>Service, Stylist, Retail added, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Salon Manager</h3><p>Account, Contact, Opened, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarryfield</h3><p>Payer, Due, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Role title, Hourly rate, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Salon Manager</h3><p>Item, Last cost, Lead days, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarryfield</h3><p>Location, Closed, Minutes, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quarryfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@multi-salon-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@multi-salon-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
