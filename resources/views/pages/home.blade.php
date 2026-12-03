@extends('layouts.app')
@section('title', 'Metropost')
@section('meta_description', 'Metropost\'s Farm Notification is the agriculture record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">London · Agriculture</p>
<h1>Farm Notification</h1>
<p>Metropost\'s Farm Notification is the agriculture record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Metropost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Metropost keeps</h2>
<p class="lede">These six books are the operating record for Farm Notification. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Notification</h3><p>Field, Crop or herd, Irrigated, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Notification</h3><p>Account, Contact, Credit ok, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Metropost</h3><p>Money record, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · London</h3><p>Person, Shift, Hourly rate, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Notification</h3><p>Supplier, Supplier SKU, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Metropost</h3><p>Entry, Time, Follow up, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Metropost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-notification.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-notification.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
