@extends('layouts.app')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">{{ __('Dashboard') }}</div>

        <div class="card-body">
          @if (session('status'))
          <div class="alert alert-success" role="alert">
            {{ session('status') }}
          </div>
          @endif

          {{ __('You are logged AdminDashboard!') }}
          <span>{{ Auth::guard('admin')->user()->email;}}</span>
          <span>{{ Auth::guard('admin')->user()->name;}}</span>
          <a href="{{ route('user.logout') }}"
            onclick='event.preventDefault();document.getElementById("logout-form").submit();'>logout Admin</a>
        </div>
        <form action="{{ route('user.logout') }}" id='logout-form' class='d-none'>
          @csrf
        </form>

      </div>
    </div>
  </div>
</div>
@endsection