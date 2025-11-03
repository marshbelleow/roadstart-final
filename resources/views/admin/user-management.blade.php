<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Management | RoadStart Admin</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">
  @vite('resources/css/user-management.css')
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<body>
  <!-- ✅ SIDEBAR -->
    <aside class="sidebar">
      <div class="brand">
        <img class="brand-img" src="{{ asset('assets/rslogo.png') }}" alt="RoadStart Logo" />
      </div>

      <div class="nav">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">Overview</a>
        <a class="nav-link active" href="{{ route('admin.user-management') }}">User Management</a>
        <a class="nav-link" href="{{ route('admin.booking-management') }}">Booking Management</a>
        {{-- This route name is correct based on your web.php file --}}
      <a href="{{ route('admin.school-prices') }}" class="nav-link">Price Management</a>
      </div>

      <button class="logout" onclick="window.location.href='{{ route('login') }}'">
        Logout
      </button>
    </aside>

  <!-- ✅ MAIN CONTENT -->
  <main class="main">
    <section class="section">
      <header class="header">
        <div>
          <h2>User Management</h2>
          <p class="muted">Manage student accounts and booking records</p>
        </div>
      </header>

      <!-- ✅ USER STATS -->
      <div class="stats-section">
        <h3>User Statistics</h3>
        <p class="muted">Overview of user registrations by driving school</p>

        <div class="grid kpis">
          @php
            $schools = [
              'UPS Driving School' => $upsCount ?? 0,
              'Bakersfield Driving Academy' => $bakersfieldCount ?? 0,
              'PDI Driving Institute' => $pdiCount ?? 0,
              'Blue Chip Driving School' => $bluechipCount ?? 0,
            ];
          @endphp

          @foreach ($schools as $school => $count)
            <div class="card kpi">
              <div>
                <div class="label bold">{{ $school }}</div>
                <div class="value">{{ $count }}</div>
                <div class="muted small">registered users</div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- ✅ SEARCH BAR -->
      <form method="GET" class="search-bar">
        <input 
          type="text" 
          name="search" 
          value="{{ $search ?? '' }}" 
          placeholder="Search users by name or email..."
        />
        <button type="submit">Search</button>
      </form>

      <!-- ✅ USER TABLE -->
      <div class="card">
        <div class="table-wrap borderless">
 <table class="table">
  <thead>
    <tr>
      <th>User</th>
      <th>Contact</th>
      <th>Lessons</th>
      <th>Join Date</th>
      <th class="align-right">Actions</th>
    </tr>
  </thead>

  <tbody>
    @forelse ($users as $user)
    <tr>
      <td>
        <div class="user">
          <div class="avatar">{{ strtoupper(substr($user->firstname ?? '?', 0, 1)) }}</div>
          <div class="meta">
            <div class="name">{{ $user->firstname }} {{ $user->lastname }}</div>
          </div>
        </div>
      </td>

      <td>
        <div>📧 {{ $user->email }}</div>
        <div>📞 {{ optional($user->bookings->first())->phone ?? 'No phone' }}</div>
      </td>

      <td>{{ $user->bookings_count ?? 0 }}</td>

      <td>{{ $user->created_at->format('Y-m-d') }}</td>

      <td class="align-right">
        <a href="{{ route('admin.user.view', $user->id) }}" class="btn">
          <img src="{{ asset('assets/icons/eye.png') }}" alt="" />View
        </a>

        <form action="{{ route('admin.user.delete', $user->id) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn delete" onclick="return confirm('Are you sure you want to delete this user? All bookings will be removed?')">
            <img src="{{ asset('assets/icons/trash.svg') }}" alt="" />Delete
          </button>
        </form>
      </td>
    </tr>
    @empty
      <tr>
        <td colspan="5" class="align-center muted">
          <em>No user data available yet.</em>
        </td>
      </tr>
    @endforelse
  </tbody>
</table>
          <div class="pagination">
            {{ $users->links() }}
          </div>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
