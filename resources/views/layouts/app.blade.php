<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Reviews</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
  <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio"></script>

  {{-- blade-formatter-disable --}}
  <style type="text/tailwindcss">
    .btn {
      @apply bg-white rounded-md px-4 py-2 text-center font-medium text-slate-500 shadow-sm ring-1 ring-slate-700/10 hover:bg-slate-50 h-10;
    }

    .input {
      @apply shadow-sm appearance-none border w-full py-2 px-3 text-slate-700 leading-tight focus:outline-none rounded-md border-slate-300;
    }

    .filter-container {
      @apply mb-4 flex space-x-2 rounded-md bg-slate-100 p-2;
    }

    .filter-item {
      @apply flex w-full items-center justify-center rounded-md px-4 py-2 text-center text-sm font-medium text-slate-500;
    }

    .filter-item-active {
      @apply bg-white shadow-sm text-slate-800 flex w-full items-center justify-center rounded-md px-4 py-2 text-center text-sm font-medium;
    }

    .book-item {
      @apply text-sm rounded-md bg-white p-4 leading-6 text-slate-900 shadow-md shadow-black/5 ring-1 ring-slate-700/10;
    }

    .book-title {
      @apply text-lg font-semibold text-slate-800 hover:text-slate-600;
    }

    .book-author {
      @apply block text-slate-600;
    }

    .book-rating {
      @apply text-sm font-medium text-slate-700;
    }

    .book-review-count {
      @apply text-xs text-slate-500;
    }

    .empty-book-item {
      @apply text-sm rounded-md bg-white py-10 px-4 text-center leading-6 text-slate-900 shadow-md shadow-black/5 ring-1 ring-slate-700/10;
    }

    .empty-text {
      @apply font-medium text-slate-500;
    }

    .reset-link {
      @apply text-slate-500 underline;
    }

    /* Error handling styles */
    .error-container {
      @apply bg-red-50 border border-red-200 text-red-800 rounded-md p-4;
    }

    .error-container ul {
      @apply list-disc pl-5;
    }

    .error-message {
      @apply text-red-600 text-sm mt-1;
    }

    .error-input {
      @apply border-red-300 focus:ring-red-500 focus:border-red-500;
    }

    /* Flash message styles */
    .flash-success {
      @apply bg-green-50 border border-green-200 text-green-800 rounded-md p-4 mb-4;
    }

    .flash-error {
      @apply bg-red-50 border border-red-200 text-red-800 rounded-md p-4 mb-4;
    }

    .flash-info {
      @apply bg-blue-50 border border-blue-200 text-blue-800 rounded-md p-4 mb-4;
    }
  </style>
  {{-- blade-formatter-enable --}}
  
  <style>
    .pagination {
      display: flex;
      justify-content: center;
      list-style: none;
      padding: 0;
      margin: 1rem 0;
    }
    
    .pagination li {
      margin: 0 0.25rem;
    }
    
    .pagination li a, .pagination li span {
      display: block;
      padding: 0.5rem 0.75rem;
      border-radius: 0.375rem;
      border: 1px solid #e2e8f0;
      color: #64748b;
      text-decoration: none;
    }
    
    .pagination li.active span {
      background-color: #e2e8f0;
      color: #1e293b;
      font-weight: 500;
    }
    
    .pagination li a:hover {
      background-color: #f1f5f9;
    }
  </style>
</head>

<body class="container mx-auto mt-10 mb-10 max-w-3xl">
  @if (session('success'))
    <div class="flash-success">
      {{ session('success') }}
    </div>
  @endif

  @if (session('error'))
    <div class="flash-error">
      {{ session('error') }}
    </div>
  @endif

  @if (session('info'))
    <div class="flash-info">
      {{ session('info') }}
    </div>
  @endif

  @yield('content')
</body>

</html>