@extends('master')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table class="table">
  <thead>
    <tr>

      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Phone</th>
      <th scope="col">Message</th>
    </tr>
  </thead>
  <tbody>
    @foreach($contacts as $contact)
    <tr>
      <th scope="row">{{ $contact->name }}</th>
      <td>{{ $contact->email }}</td>
      <td>{{$contact->phone}}</td>
      <td>{{ $contact->message }}</td>
    </tr>
    @endforeach
  </tbody>
</table>
</body>
</html>
@endsection
