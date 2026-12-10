<!DOCTYPE html>
<html>

<head>
  <title>Student Manager</title>
</head>

<body>

  <h1>Student Manager</h1>

  <h2>Add New Student</h2>

  <form action="/students" method="POST">

    @csrf

    <label>Name:</label>
    <input type="text" name="name" value="{{ old('name') }}">
    @error('name')
    <div style="color: red;">
      {{ $message }}
    </div>
    @enderror

    <br><br>

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email') }}">
    @error('email')
    <div style="color: red;">
      {{ $message }}
    </div>
    @enderror

    <br><br>

    <label>Age:</label>
    <input type="number" name="age">

    <br><br>

    <button type="submit">Add Student</button>

  </form>

  <h2>All Students</h2>

  <table border="1" cellpadding="10">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Age</th>
      <th>Update</th>
      <th>Action</th>
    </tr>

    @foreach($students as $student)
    <tr>
      <td>{{ $student->id }}</td>
      <td>{{ $student->name }}</td>
      <td>{{ $student->email }}</td>
      <td>{{ $student->age }}</td>
      <td><a href="/students/{{ $student->id }}/edit">Edit</a><br></td>
      <td>
        <form action="/students/{{ $student->id }}" method="POST">

          @csrf
          @method('DELETE')

          <button type="submit">Delete</button>

        </form>
      </td>
    </tr>
    @endforeach

  </table>


</body>

</html>