@extends('layouts.app')
@section('title', 'Keelline')
@section('meta_description', 'Keelline\'s Audit Log Transport is the transport record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Doha · Transport</p>
<h1>Audit Log Transport</h1>
<p>Keelline\'s Audit Log Transport is the transport record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Keelline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Keelline keeps</h2>
<p class="lede">These six books are the operating record for Audit Log Transport. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Audit Log Transport</h3><p>Unit, Plate, Delivered, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Audit Log Transport</h3><p>Account, Contact, Credit ok, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Keelline</h3><p>Money record, Payer, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Doha</h3><p>Person, Role title, Phone, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Audit Log Transport</h3><p>Supplier, Item, Lead days, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Keelline</h3><p>Entry, Happened, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Keelline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@audit-log-transport.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@audit-log-transport.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
