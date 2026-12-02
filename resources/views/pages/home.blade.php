@extends('layouts.app')
@section('title', 'Stonedesk')
@section('meta_description', 'For restaurant in Amsterdam, Stonedesk uses Waitlist Manager instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Restaurant</p>
<h1>Waitlist Manager</h1>
<p>For restaurant in Amsterdam, Stonedesk uses Waitlist Manager instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Stonedesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Stonedesk keeps</h2>
<p class="lede">These six books are the operating record for Waitlist Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Waitlist Manager</h3><p>Ticket, Table, Covers, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Waitlist Manager</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Stonedesk</h3><p>Money record, Due, Money state, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Person, Phone, Hired, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Waitlist Manager</h3><p>Supplier, Last cost, Next delivery, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Stonedesk</h3><p>Entry, Follow up, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Stonedesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@waitlist-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@waitlist-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
