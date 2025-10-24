@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Database yang sedang digunakan:</h3>
    <p><strong>{{ $db_name }}</strong></p>
</div>
@endsection
