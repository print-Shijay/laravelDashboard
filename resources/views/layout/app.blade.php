<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Dashboard</title>
</head>
<style>
     html, body {
        height: 100vh;
        margin: 0;
        padding: 0;
    }
</style>
<body>
    <nav class="navbar navbar-expand-lg  p-3" style="height: 70px;">
        <h1 class="navbar-brand">Dashboard</h1>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('add-product-form') }}">Add Product</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Pricing</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Contact</a>
        </li>
      </ul>
    </div>

  </div>
    </nav>

    <main class="">

        <div class="d-flex" style="height: calc(100vh - 70px);">
            <div class="left  d-flex flex-column  p-3" style="width: 20%;">
                @yield('side')

            </div>

            <div class="right  mt-1 border border-dark rounded-top-3 p-3 bg-light" style="width: 80%;">
                @yield('content')
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
