@extends('layouts.app')

@section('title', 'Edit Training - FitPro')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection
<style>
    form.form {
    max-width: 700px;
    }


    textarea{
    padding: 0.75rem;
    border: 1px solid #333;
    border-radius: 8px;
    font-size: 1rem;
    background: #1a1a1a;
    color: #fff;
    transition: border-color 0.3s, box-shadow 0.3s;
    }
</style>
@section('content')
<form class='form' method="POST" action="{{ route('trainings.update', $training->id) }}">
    @csrf
    @method('PUT')
    <label>Title</label>
    <input type="text" name="title" value="{{ $training->title}}"/>
    <label>Description</label>
    <textarea name="description" rows="8" cols="20" value="{{ $training->description}}">{{ $training->description}}</textarea>
    <label>Price</label>
    <input type="text" name="price" value="{{ $training->price}}"/>
    <label>Duration</label>
    <input type="text" name="duration" value="{{ $training->duration}}"/>
    <label>Max clients</label>
    <input type="number" name="max_clients" value="{{ $training->max_clients}}"/>
    <button type="submit">Submit</button>
</form>
@endsection