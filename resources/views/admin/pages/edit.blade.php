@extends('layouts.components.admin.main-layout')

@section('title', 'Edit Page')
@section('description', 'Update static page')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Edit: {{ $page->title }}</h4>
    <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">Back</a>
  </div>
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @include('admin.pages.partials.form', ['route' => route('admin.pages.update', $page), 'method' => 'PUT'])
@endsection


