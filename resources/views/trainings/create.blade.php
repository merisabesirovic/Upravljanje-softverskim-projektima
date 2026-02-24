@extends('layouts.app')

@section('title', 'Create Training - FitPro')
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

    .container h2{
        padding: 10px;
        background-color:green;
        border-radius:5px;
    }
</style>
@section('content')
<div class='container'>
    <h2>Welcome new trainer, create your training!</h2>
<form class="form" method="POST" action="{{ route('trainings.store') }}">
    @csrf
    <label>Title</label>
    <input type="text" name="title" placeholder="Enter title"/>
    <label>Description</label>
    <textarea name="description" rows="8" cols="20" placeholder="Enter description"></textarea>
    <label>Price</label>
    <input type="text" name="price" placeholder="In dollars"/>
    <label>Duration</label>
    <input type="text" name="duration" placeholder="Enter hours e.g. (1.5)"/> 
    <label>Max clients</label>
    <input type="number" name="max_clients" placeholder="Max clients"/>
    <button type="submit">Submit</button>
</form>
</div>
@endsection
