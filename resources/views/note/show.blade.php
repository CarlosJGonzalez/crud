@extends('layouts.app')

@section('content')
<a href="{{ route('note.index') }}">Back</a>
    {{ $note->title }}
    {{ $note->description }}
@endsection