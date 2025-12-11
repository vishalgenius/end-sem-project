<?php include('backend/auth_check.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - GoCampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-50">

<header class="bg-white shadow-sm">
  <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
    <a href="index.php" class="font-bold text-xl text-primary-blue">GoCampus</a>
    <div>
      <a href="book-ride.php" class="mr-4 text-gray-700">Book Ride</a>
      <a href="logout.php" class="bg-red-600 text-white py-2 px-4 rounded">Logout</a>
    </div>
  </div>
</header>

<main class="max-w-7xl mx-auto p-8">
  <h1 class="text-3xl font-bold mb-4">Dashboard</h1>
  <p class="text-gray-600 mb-6">Welcome, <?php echo htmlspecialchars($_SESSION['user']['full_name']); ?></p>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="bg-white p-6 rounded-xl shadow-custom-card">
      <p class="text-sm font-medium text-gray-500 mb-1">Total Rides</p>
      <p class="text-4xl font-extrabold text-gray-900">0</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-custom-card">
      <p class="text-sm font-medium text-gray-500 mb-1">Total Spent</p>
      <p class="text-4xl font-extrabold text-gray-900">₹0</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-custom-card">
      <p class="text-sm font-medium text-gray-500 mb-1">Upcoming</p>
      <p class="text-4xl font-extrabold text-gray-900">0</p>
    </div>
  </div>

  <div class="bg-white p-8 rounded-xl shadow-custom-card">
    <h2 class="text-xl font-semibold mb-4">Upcoming Rides</h2>
    <p class="text-gray-500">No upcoming rides</p>
  </div>
</main>

</body>
</html>
