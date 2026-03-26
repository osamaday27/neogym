@extends('layouts.masterliveware')

@section('content')
    @livewire('gym.class-edit', ['id' => $id])
@endsection
