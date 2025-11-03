<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-t-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>School Prices | RoadStart</title>
  @vite('resources/css/school-prices.css')
  <link rel="icon" type="image/png" href="{{ asset('assets/roadstartlogo.svg') }}">
</head>

<body>

@php
/**
 * ✅ Market Position Helper
 */
function getMarket($name, $price) {

    // --- THEORETICAL ---
    if (str_contains($name, 'Theoretical (Car)')) {
        if ($price < 1600) return 'Below Market';
        if ($price <= 1800) return 'Average';
        return 'Above Market';
    }
    if (str_contains($name, 'Theoretical (Motorcycle)')) {
        if ($price < 1300) return 'Below Market';
        if ($price <= 1500) return 'Average';
        return 'Above Market';
    }

    // --- PRACTICAL CAR ---
    if (str_contains($name, 'Beginner Package')) {
        if ($price < 1800) return 'Below Market';
        if ($price <= 2000) return 'Average';
        return 'Above Market';
    }
    if (str_contains($name, 'Intermediate Package')) {
        if ($price < 2200) return 'Below Market';
        if ($price <= 2500) return 'Average';
        return 'Above Market';
    }
    if (str_contains($name, 'Advanced Package')) {
        if ($price < 2600) return 'Below Market';
        if ($price <= 3000) return 'Average';
        return 'Above Market';
    }
    if (str_contains($name, 'Defensive Driving Package')) {
        if ($price < 2600) return 'Below Market'; // uses same 10-lesson rule
        if ($price <= 3000) return 'Average';
        return 'Above Market';
    }
    if ($name === 'Per Hour Lesson') {
        if ($price < 500) return 'Below Market';
        if ($price <= 800) return 'Average';
        return 'Above Market';
    }

    // --- PRACTICAL MOTORCYCLE ---
    if (str_contains($name, 'Beginner Motorcycle Package')) {
        if ($price < 1450) return 'Below Market';
        if ($price <= 1650) return 'Average';
        return 'Above Market';
    }
    if (str_contains($name, 'Intermediate Motorcycle Package')) {
        if ($price < 1750) return 'Below Market';
        if ($price <= 2050) return 'Average';
        return 'Above Market';
    }
    if (str_contains($name, 'Advanced Motorcycle Package')) {
        if ($price < 2100) return 'Below Market';
        if ($price <= 2400) return 'Average';
        return 'Above Market';
    }
    if (str_contains($name, 'Defensive Riding Package')) {
        if ($price < 2100) return 'Below Market';
        if ($price <= 2400) return 'Average';
        return 'Above Market';
    }
    if ($name === 'Per Hour Ride') {
        if ($price < 400) return 'Below Market';
        if ($price <= 700) return 'Average';
        return 'Above Market';
    }

    return 'N/A';
}
@endphp

<aside class="sidebar">
  <div class="brand">
    <img src="{{ asset('assets/rslogo.png') }}" alt="RoadStart Logo" class="brand-img" />
  </div>
  <nav class="nav">
    <a href="{{ route('admin.dashboard') }}" class="nav-link">Overview</a>
    <a href="{{ route('admin.user-management') }}" class="nav-link">User Management</a>
    <a href="{{ route('admin.booking-management') }}" class="nav-link">Booking Management</a>
    <a href="{{ route('admin.school-prices') }}" class="nav-link active">School Price Management</a>
  </nav>
  <button class="logout" onclick="window.location.href='{{ route('login') }}'">Logout</button>
</aside>

<main class="main">
  <div class="pricing-container">
    <h2>Package Pricing</h2>
    <p>View and edit prices for each driving school</p>

    <nav class="school-tabs">
      @foreach ($schools as $school)
        <a href="{{ route('admin.school-prices', ['school' => $school->id]) }}"
           class="{{ isset($selectedSchool) && $selectedSchool->id == $school->id ? 'active' : '' }}">
          {{ $school->school_name }}
        </a>
      @endforeach
    </nav>

    @if(isset($selectedSchool))
      <div class="selected-school-card">
        <div class="icon">{{ substr($selectedSchool->school_name, 0, 1) }}</div>
        <div class="info">
          <h3>{{ $selectedSchool->school_name }}</h3>
          <p>{{ $packages_count ?? 0 }} packages available</p>
        </div>
      </div>

      {{-- THEORETICAL PACKAGES --}}
      <h3 class="table-header">Theoretical Lessons</h3>
      @php
        $theoreticalPackages = [
          ['name' => 'Theoretical (Car)', 'price' => $selectedSchool->theoretical_car],
          ['name' => 'Theoretical (Motorcycle)', 'price' => $selectedSchool->theoretical_motorcycle],
        ];
        $displayTheoreticalPackages = array_filter($theoreticalPackages, fn($pkg) => $pkg['price'] > 0);
      @endphp

      <table class="pricing-table">
        <thead>
          <tr>
            <th>Lesson Type</th>
            <th>Current Price</th>
            <th>Market Position</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($displayTheoreticalPackages as $package)
            @php $market = getMarket($package['name'], $package['price']); @endphp
            <tr>
              <td>{{ $package['name'] }}</td>
              <td>₱{{ number_format($package['price'], 0) }}</td>
              <td>
                <span class="badge badge-{{ strtolower(str_replace(' ', '-', $market)) }}">{{ $market }}</span>
              </td>
              <td><a href="#" class="btn-edit">Edit</a></td>
            </tr>
          @empty
            <tr><td colspan="4" class="no-packages">No theoretical lessons found for this school.</td></tr>
          @endforelse
        </tbody>
      </table>

      {{-- CAR PACKAGES --}}
      <h3 class="table-header">Car Packages</h3>
      @php
        $carPackages = [
          ['name' => 'Beginner Package', 'price' => $selectedSchool->car_beginner],
          ['name' => 'Intermediate Package', 'price' => $selectedSchool->car_intermediate],
          ['name' => 'Advanced Package', 'price' => $selectedSchool->car_advanced],
          ['name' => 'Defensive Driving Package', 'price' => $selectedSchool->car_defensive],
          ['name' => 'Per Hour Lesson', 'price' => $selectedSchool->car_per_hour],
        ];
        $displayCarPackages = array_filter($carPackages, fn($pkg) => $pkg['price'] > 0);
      @endphp

      <table class="pricing-table">
        <thead>
          <tr>
            <th>Package Name</th>
            <th>Current Price</th>
            <th>Market Position</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($displayCarPackages as $package)
            @php $market = getMarket($package['name'], $package['price']); @endphp
            <tr>
              <td>{{ $package['name'] }}</td>
              <td>₱{{ number_format($package['price'], 0) }}</td>
              <td>
                <span class=" badge badge-{{ strtolower(str_replace(' ', '-', $market)) }}">{{ $market }}</span>
              </td>
              <td><a href="#" class="btn-edit">Edit</a></td>
            </tr>
          @empty
            <tr><td colspan="4" class="no-packages">This school has no active car packages.</td></tr>
          @endforelse
        </tbody>
      </table>

      {{-- MOTORCYCLE PACKAGES --}}
      <h3 class="table-header">Motorcycle Packages</h3>
      @php
        $motorcyclePackages = [
          ['name' => 'Beginner Motorcycle Package', 'price' => $selectedSchool->motor_beginner],
          ['name' => 'Intermediate Motorcycle Package', 'price' => $selectedSchool->motor_intermediate],
          ['name' => 'Advanced Motorcycle Package', 'price' => $selectedSchool->motor_advanced],
          ['name' => 'Defensive Riding Package', 'price' => $selectedSchool->motor_defensive],
          ['name' => 'Per Hour Ride', 'price' => $selectedSchool->motor_per_hour],
        ];
        $displayMotorcyclePackages = array_filter($motorcyclePackages, fn($pkg) => $pkg['price'] > 0);
      @endphp

      <table class="pricing-table">
        <thead>
          <tr>
            <th>Package Name</th>
            <th>Current Price</th>
            <th>Market Position</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($displayMotorcyclePackages as $package)
            @php $market = getMarket($package['name'], $package['price']); @endphp
            <tr>
              <td>{{ $package['name'] }}</td>
              <td>₱{{ number_format($package['price'], 0) }}</td>
              <td>
                <span class="badge badge-{{ strtolower(str_replace(' ', '-', $market)) }}">{{ $market }}</span>
              </td>
              <td><a href="#" class="btn-edit">Edit</a></td>
            </tr>
          @empty
            <tr><td colspan="4" class="no-packages">This school has no active motorcycle packages.</td></tr>
          @endforelse
        </tbody>
      </table>

      {{-- SUMMARY --}}
      <div class="summary-grid">
        <div class="summary-card">
          <h4>School Average</h4>
          <p>₱{{ number_format($summary['average'], 0) }}</p>
        </div>
        <div class="summary-card">
          <h4>Lowest Package</h4>
          <p>₱{{ number_format($summary['lowest'], 0) }}</p>
        </div>
        <div class="summary-card">
          <h4>Highest Package</h4>
          <p>₱{{ number_format($summary['highest'], 0) }}</p>
        </div>
      </div>
    @endif
  </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".btn-edit").forEach(btn => {
    btn.addEventListener("click", async (e) => {
      e.preventDefault();

      const row = btn.closest("tr");
      const priceCell = row.querySelector("td:nth-child(2)");

      if (btn.classList.contains("btn-save")) {
        const newPrice = priceCell.querySelector("input").value;

        if (!newPrice || newPrice <= 0) {
          alert("Please enter a valid price.");
          return;
        }

        try {
          const response = await fetch("{{ route('admin.update-school-price') }}", {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
              school_id: {{ $selectedSchool->id }},
              package_name: row.querySelector("td:first-child").textContent.trim(),
              price: newPrice
            })
          });

          const result = await response.json();

          if (result.success) {
            alert("Price updated successfully!");
            location.reload(); // ✅ refresh to update market tags
          } else {
            alert("Update failed: " + (result.error || "Unknown error"));
          }
        } catch (error) {
          console.error(error);
          alert("An error occurred while updating.");
        }

        return;
      }

      const originalPrice = priceCell.textContent.replace(/[₱,]/g, '').trim();
      priceCell.innerHTML = `<input type="number" value="${originalPrice}" class="edit-input" />`;
      btn.textContent = "Save";
      btn.classList.add("btn-save");
    });
  });
});
</script>

</body>
</html>
