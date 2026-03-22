@extends('layouts.app')
@section('content')

<a href="{{ route('note.index') }}">back</a>

<form method="POST" action="{{ route('note.store') }}">
    @csrf
    <label >Title</label>
    <input type="text" name="title"/>

     <label >Description</label>
    <input type="text" name="description"/>

     <label >Done:</label>
    <select name="done">
        <option value="0">false</option>
        <option value="1">true</option>
</select>
 <label >Autor</label>
    <input type="text" name="author"/>

    <input type="submit" value="create">


</form>


@endsection