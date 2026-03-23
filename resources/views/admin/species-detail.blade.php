@extends('layouts.app')

@section('title', $species->name)

@section('content')
    @livewire('species-detail', ['species' => $species], key('species-detail-' . $species->id))
@endsection
