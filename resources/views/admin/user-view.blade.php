<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Details | RoadStart Admin</title>
  @vite('resources/css/user-view.css')
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">
</head>
<body>

  <h2>{{ $user->firstname }} {{ $user->lastname }}</h2>
  <p>Email: {{ $user->email }}</p>

  <h3>Enrolled Packages</h3>

  @if($user->bookings->count() > 0)
    <table class="table">
      <thead>
        <tr>
          <th>School</th>
          <th>Lesson Type</th>
          <th>Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach($user->bookings as $booking)
        <tr>
          <td>{{ $booking->school_name }}</td>
          <td>{{ $booking->lesson_type }}</td>
          <td>{{ $booking->lesson_date }}</td>
          <td>{{ $booking->status }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  @else
    <p>No bookings found.</p>
  @endif

  <a href="{{ route('admin.user-management') }}" class="btn">Back</a>

</body>
</html>
