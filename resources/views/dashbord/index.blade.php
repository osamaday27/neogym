@extends('layouts.masterliveware')

@section('title')
    {{ trans('bank_trans.reconciliation') }}
@stop

@section('content')
 
          @livewire('gym.gym-dashboard')
      
@endsection

