<?php
session_start();

if (isset($_SESSION['user_id'])) {
  header("Location: account.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login with OTP | Jetayu</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-white via-gray-100 to-white min-h-screen flex items-center justify-center px-4">

  <div class="bg-white shadow-xl rounded-3xl p-8 max-w-md w-full">
    <div class="text-center mb-6">
      <h2 class="text-3xl font-extrabold text-gray-800">🔐 Login with OTP</h2>
      <p class="text-gray-500 text-sm mt-2">Enter your mobile number to receive an OTP</p>
    </div>

    <form action="send-otp.php" method="POST" class="space-y-5">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Mobile Number</label>
        <input type="text" name="mobile" maxlength="10" pattern="\d{10}" required placeholder="e.g. 9876543210"
          class="w-full border border-gray-300 px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
      </div>

      <button type="submit" class="w-full py-3 bg-gradient-to-r from-indigo-500 to-blue-500 text-white font-semibold rounded-xl shadow-md hover:brightness-110 transition">
        Send OTP
      </button>
    </form>

    <div class="mt-6 text-center text-sm text-gray-500">
      Don’t have an account? You’ll be auto-registered.
    </div>
  </div>

</body>
</html>
