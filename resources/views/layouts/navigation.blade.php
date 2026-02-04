<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <!-- Brand/Logo -->
        <a class="navbar-brand fw-bold" href="{{ url('/dashboard') }}" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            <span style="font-size: 1.5rem;">📚</span> Library System
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <!-- Dashboard Link -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" 
                       href="{{ route('dashboard') }}">
                        📊 Dashboard
                    </a>
                </li>

                <!-- Books Link -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('books.*') ? 'active fw-bold' : '' }}" 
                       href="{{ route('books.index') }}">
                        📚 Books
                    </a>
                </li>
                <<a href="{{ route('books.trash') }}" class="nav-link">
<i class="bi bi-trash"></i> Trash
@if(\App\Models\Book::onlyTrashed()->count() > 0)
    <span class="badge bg-danger">{{ \App\Models\Book::onlyTrashed()->count() }}</span>
@endif
</a>
</a>

             
                    </a>
                   
                          
                            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger" style="cursor: pointer;">
                                    🚪 Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar {
        border-bottom: 3px solid transparent;
        border-image: linear-gradient(90deg, #667eea, #764ba2);
        border-image-slice: 1;
    }

    .navbar-brand {
        font-size: 1.5rem;
        font-weight: 800;
    }

    .nav-link {
        font-weight: 500;
        color: #4a5568;
        transition: all 0.3s ease;
        padding: 8px 16px !important;
        border-radius: 8px;
        margin: 0 4px;
    }

    .nav-link:hover {
        color: #667eea;
        background: rgba(102, 126, 234, 0.1);
    }

    .nav-link.active {
        color: #667eea !important;
        background: rgba(102, 126, 234, 0.1);
    }

    .dropdown-menu {
        border-radius: 12px;
        border: none;
        padding: 10px;
        min-width: 200px;
    }

    .dropdown-item {
        border-radius: 8px;
        padding: 10px 16px;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .dropdown-item:hover {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
    }

    .dropdown-item.text-danger:hover {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444 !important;
    }

    .navbar-toggler {
        border: 2px solid #667eea;
    }

    .navbar-toggler:focus {
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }
</style>