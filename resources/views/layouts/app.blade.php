<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'To-Do List')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>
    body {
      background-color: #f8f9fa;
      padding: 20px;
    }
    .todo-column {
      background-color: #fff;
      border-radius: 8px;
      padding: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      margin-bottom: 20px;
    }
    .todo-card {
      margin-bottom: 10px;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #e3e3e3;
      position: relative;
    }
    .todo-card .avatar {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      margin-right: 10px;
    }
    .todo-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
    }
  .todo-card {
  background: #fff;
  border-radius: 10px;
  padding: 10px 12px;
  position: relative;
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.todo-title {
  font-weight: 600;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.avatar {
  width: 35px;
  height: 35px;
  border-radius: 50%;
  object-fit: cover;
}
.role-directory-modal-container {
    background-color: var(--primary-white);
    padding: 15px;
    border-radius: 10px;
}

  </style>
</head>
<body>

  {{-- Header --}}
  @include('partials.header')

  {{-- Page Content --}}
  <main class="container p-4 bg-white">
    @yield('content')
  </main>

  
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/index.js') }}"></script>

</body>

</html>
