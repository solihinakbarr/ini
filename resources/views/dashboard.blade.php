@extends('layouts.app')

@section('title', 'Dashboard')

@section('header', 'Dashboard')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">

    </div>
</div>
@endsection