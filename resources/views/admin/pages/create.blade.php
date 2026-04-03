@extends('layouts.components.admin.main-layout')

@section('title', 'Create Page')
@section('description', 'Add a new static page')

@section('content')
  <h4 class="mb-4">Create Page</h4>
  @include('admin.pages.partials.form', ['route' => route('admin.pages.store'), 'method' => 'POST'])
@endsection


