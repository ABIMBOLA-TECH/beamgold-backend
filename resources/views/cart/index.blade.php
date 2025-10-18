@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Your Cart</h2>
  @foreach($cart as $item)
    <div class="card mb-3">
      <img src="{{ Storage::url($item['image']) }}" width="100">
      <div class="card-body">
        <h5>{{ $item['name'] }}</h5>
        <p>₦{{ number_format($item['price']) }} x {{ $item['quantity'] }}</p>
      </div>
    </div>
  @endforeach
</div>
@endsection
