@extends('layouts.storefront')

@section('content')
    @include('storefront.home.'.$store->type()->value)
@endsection
