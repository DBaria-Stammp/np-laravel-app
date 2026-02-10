@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
    <livewire:posts.edit :post="$post" />
@endsection

