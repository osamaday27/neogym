@extends('layouts.masterliveware')

@section('title')
    {{ __('gym_trans.dashboard') }}
@stop

@section('content')
 
          @livewire('gym.gym-dashboard')
      
@endsection

