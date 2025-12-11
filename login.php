<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <link rel="stylesheet" href="styles.css" />
  <script src="scripts/tailwind.js"></script>
  <link rel="icon" type="image/x-icon" href="images/logo.png" />
</head>
<body class="flex flex-col min-h-screen bg-[#f1f3f4] text-main">
  <header class="sticky top-0 z-50 bg-white shadow-md border-b border-gray-200">
    <nav class="container mx-auto flex items-center justify-between px-6 py-4">
      <div class="flex items-center space-x-3">
        <span class="font-extrabold text-2xl tracking-wide">Ran.dzzy</span>
      </div>
      <div class="flex items-center space-x-3">
      
    </nav>
  </header>
  <main class="flex-grow flex items-center justify-center px-6 py-16">
    <div class="bg-white shadow-lg rounded-2xl p-10 w-full max-w-md border border-gray-100">
      <div class="text-center mb-8">
        <h1 class="text-3xl font-extrabold text-main">Login Here!</h1>
        <p class="text-gray-600 mt-2">For authorized management use only.</p>
      </div>

      <form x-data="loginUser()" @submit.prevent="submit" class="space-y-5">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Username:</label>
          <input type="text" x-model="username" 
            class="block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-transparent transition">
        </div>
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Password:</label>
          <input type="password" x-model="password" 
            class="block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-transparent transition">
        </div>

        <button type="submit"
          class="w-full bg-main text-white font-semibold py-2.5 rounded-lg hover:bg-secondary transition">
          Sign In
        </button>

        <p class="text-center text-sm text-gray-600 mt-4">
          Don’t have an account?
          <a href="register.php" class="text-main font-semibold hover:underline">Register here</a>
        </p>
      </form>
    </div>
  </main>

      <footer>
      <div
        class="bg-white border-t border-gray-200 shadow-[0_-4px_12px_rgba(0,0,0,0.08)] text-center p-4 mt-12 font-roboto text-sm text-gray-600">
        &copy; 2025 Ran.dzzy. All rights reserved.
      </div>
    </footer>
  <script src="scripts/resumeSwal.js"></script>
  <script>
    function loginUser() {
      return {
        username: '',
        password: '',

        async submit() {
          try {
            const response = await fetch('core/api.php', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json'
              },
              body: JSON.stringify({
                action: 'login',
                username: this.username,
                password: this.password
              })
            });

            const result = await response.json();

            if (result.success) {
              showSuccess(result.message);
              setTimeout(() => {
                window.location.href = "editResume.php";
              }, 2000);
            } else {
              showError(`Login failed: ${result.message}`);
            }
          } catch (error) {
            showError(`Login error: ${error.message}`);
          }
        }
      }
    }
  </script>
</body>
</html>