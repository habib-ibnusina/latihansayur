@extends('layouts.app')

@section('content')
<div class="pagetitle">
    <h1>{{ $title }}</h1>
    @if(!empty($subtitle))
        <p>{{ $subtitle }}</p>
    @endif
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $title }}</h5>
                    <p>{{ $message }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
