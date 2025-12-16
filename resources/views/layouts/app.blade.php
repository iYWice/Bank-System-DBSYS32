<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Management Dashboard</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons (Crucial for the modern look) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* Define the width of the sidebar for calculation */
        :root {
            --sidebar-width: 250px;
        }

        body {
            /* Enable scrolling for the whole page */
            background-color: #f8f9fa;
            /* Light gray background */
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: #2c3e50;
            /* Deep blue/charcoal for a modern, professional dark theme */
            color: #ecf0f1;
            /* Light text color */
            padding: 1.5rem 1rem;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ecf0f1;
            margin-bottom: 2rem;
            display: block;
            text-align: center;
        }

        .sidebar-nav a {
            color: #bdc3c7;
            /* Lighter text for links */
            text-decoration: none;
            display: flex;
            /* Use flex for icon alignment */
            align-items: center;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            /* Smoother corners */
            margin-bottom: 0.5rem;
            transition: all 0.2s;
        }

        .sidebar-nav a:hover {
            background: #34495e;
            /* Slightly lighter blue on hover */
            color: white;
            transform: translateX(3px);
            /* Subtle hover effect */
        }

        /* Styling for the icon within the link */
        .sidebar-nav a i {
            font-size: 1.1rem;
            margin-right: 10px;
        }

        .content {
            margin-left: var(--sidebar-width);
            /* Push content over */
            width: calc(100% - var(--sidebar-width));
            padding: 1.5rem 1rem;
            min-height: 100vh;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-bank me-2"></i> FinTrack
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-primary text-white' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'bg-primary text-white' : '' }}">
                <i class="bi bi-people-fill"></i> Customers
            </a>
            <a href="{{ route('loans.index') }}" class="{{ request()->routeIs('loans.*') ? 'bg-primary text-white' : '' }}">
                <i class="bi bi-cash-stack"></i> Loans
            </a>
            <a href="{{ route('transactions.index') }}" class="{{ request()->routeIs('transactions.*') ? 'bg-primary text-white' : '' }}">
                <i class="bi bi-receipt"></i> Transactions
            </a>
            <a href="{{ route('banks.index') }}" class="{{ request()->routeIs('banks.*') ? 'bg-primary text-white' : '' }}">
                <i class="bi bi-building-fill-check"></i> Banks
            </a>
        </nav>

        {{-- Optional: Add a subtle logout link area --}}
        <div class="mt-auto pt-4 border-top">
            {{-- Assuming a logout link/form exists --}}
            {{-- <a href="{{ route('logout') }}" class="text-danger-emphasis">
            <i class="bi bi-box-arrow-right"></i> Logout
            </a> --}}
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>