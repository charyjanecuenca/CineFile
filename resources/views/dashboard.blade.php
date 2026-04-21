<x-app-layout>
    <div class="row g-4 mb-5 animate-fade-in">
        <div class="col-md-4">
            <div class="glass-card stat-card">
                <h3 class="fw-bold mb-0">{{ $movies->count() }}</h3>
                <p class="text-white-50 mb-0 small text-uppercase tracking-wider">Total Items</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card stat-card">
                <h3 class="fw-bold mb-0 text-success">{{ $movies->where('status', 'watched')->count() }}</h3>
                <p class="text-white-50 mb-0 small text-uppercase tracking-wider">Watched</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card stat-card">
                <h3 class="fw-bold mb-0 text-gradient">{{ $movies->where('status', 'watchlist')->count() }}</h3>
                <p class="text-white-50 mb-0 small text-uppercase tracking-wider">In Watchlist</p>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h2 class="fw-bold mb-0">My Watchlist</h2>
        <button class="btn btn-premium px-4" data-bs-toggle="modal" data-bs-target="#addMovieModal">
            <i class="bi bi-plus-lg me-2"></i> Add Movie / Series
        </button>
    </div>

    <!-- Search & Filter Bar -->
    <div class="glass-card p-3 mb-4 animate-fade-in">
        <form action="{{ route('dashboard') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-white bg-opacity-10 border-0 text-white placeholder-glow" placeholder="Search by title or description...">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select bg-dark border-secondary text-white">
                    <option value="">All Statuses</option>
                    <option value="watchlist" {{ request('status') == 'watchlist' ? 'selected' : '' }}>Watchlist</option>
                    <option value="watched" {{ request('status') == 'watched' ? 'selected' : '' }}>Watched</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select bg-dark border-secondary text-white">
                    <option value="">All Types</option>
                    <option value="movie" {{ request('type') == 'movie' ? 'selected' : '' }}>Movies</option>
                    <option value="series" {{ request('type') == 'series' ? 'selected' : '' }}>Series</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="sort" class="form-select bg-dark border-secondary text-white">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest Added</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest Added</option>
                    <option value="highest_rated" {{ request('sort') == 'highest_rated' ? 'selected' : '' }}>Highest Rated</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-light w-100">Reset</a>
            </div>
        </form>
    </div>


    @if($movies->isEmpty())
        <div class="glass-card p-5 text-center mt-4">
            <p class="text-white-50 fs-5">Your watchlist is empty. Start adding some favorites!</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($movies as $movie)
                <div class="col-md-6 col-lg-4 animate-fade-in">
                    <div class="glass-card h-100 overflow-hidden">
                        <div class="p-4">
                            @if($movie->poster_url)
                                <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }} poster" class="img-fluid movie-poster mb-3 w-100" style="height: 300px;">
                            @else
                                <div class="movie-poster mb-3 w-100 d-flex align-items-center justify-content-center" style="height: 300px;">
                                    <span class="text-white-50">No Poster</span>
                                </div>
                            @endif
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge rounded-pill bg-white bg-opacity-10 text-uppercase small px-3 py-2">
                                    {{ $movie->type }}
                                </span>
                                @if($movie->rating)
                                    <span class="rating-badge">★ {{ $movie->rating }}</span>
                                @endif
                            </div>
                            <h4 class="fw-bold mb-1">{{ $movie->title }}</h4>
                            <p class="text-white-50 small mb-3 text-truncate">{{ $movie->description }}</p>
                            
                            @if($movie->review)
                                <div class="rounded p-3 mb-3" style="background: rgba(255, 255, 255, 0.05);">
                                    <p class="small mb-0 italic text-white">"{{ Str::limit($movie->review, 80) }}"</p>
                                </div>
                            @endif

                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-light w-100 rounded-pill" data-bs-toggle="modal" data-bs-target="#editMovieModal{{ $movie->id }}">
                                    Update
                                </button>
                                <form action="{{ route('movies.destroy', $movie) }}" method="POST" class="w-100">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100 rounded-pill" onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Modal -->
                <div class="modal fade" id="editMovieModal{{ $movie->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content bg-dark glass-card border-0">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold">Update Rating & Review</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('movies.update', $movie) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small text-white-50 ms-1 fw-bold">Status</label>
                                        <select name="status" class="form-select bg-white bg-opacity-10 border-0 text-white shadow-none">
                                            <option value="watchlist" {{ $movie->status == 'watchlist' ? 'selected' : '' }}>Watchlist</option>
                                            <option value="watched" {{ $movie->status == 'watched' ? 'selected' : '' }}>Watched</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small text-white-50 ms-1 fw-bold">Rating (0-10)</label>
                                        <input type="number" step="0.1" min="0" max="10" name="rating" value="{{ $movie->rating }}" class="form-control bg-white bg-opacity-10 border-0 text-white shadow-none">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small text-white-50 ms-1 fw-bold">Poster Image URL (Optional)</label>
                                        <input type="url" name="poster_url" value="{{ $movie->poster_url }}" class="form-control bg-white bg-opacity-10 border-0 text-white shadow-none" placeholder="https://example.com/image.jpg">
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label small text-white-50 ms-1 fw-bold">Your Review</label>
                                        <textarea name="review" rows="3" class="form-control bg-white bg-opacity-10 border-0 text-white shadow-none placeholder-glow">{{ $movie->review }}</textarea>
                                    </div>
                                </div>
                                <div class="p-4 pt-0">
                                    <button type="submit" class="btn btn-premium w-100 py-2 fs-6 rounded-pill">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Add Modal -->
    <div class="modal fade" id="addMovieModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark glass-card border-0">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Add New Title</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('movies.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small text-white-50 ms-1 fw-bold">Title</label>
                            <input type="text" name="title" required class="form-control bg-white bg-opacity-10 border-0 text-white shadow-none" placeholder="Movie or Series name">
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label small text-white-50 ms-1 fw-bold">Type</label>
                                <select name="type" class="form-select bg-white bg-opacity-10 border-0 text-white shadow-none">
                                    <option value="movie">Movie</option>
                                    <option value="series">Series</option>
                                </select>
                            </div>
                            <div class="col">
                                <label class="form-label small text-white-50 ms-1 fw-bold">Status</label>
                                <select name="status" class="form-select bg-white bg-opacity-10 border-0 text-white shadow-none">
                                    <option value="watchlist">Watchlist</option>
                                    <option value="watched">Watched</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-white-50 ms-1 fw-bold">Description (Optional)</label>
                            <textarea name="description" rows="2" class="form-control bg-white bg-opacity-10 border-0 text-white shadow-none placeholder-glow"></textarea>
                        </div>
                        <div class="mb-0">
                            <label class="form-label small text-white-50 ms-1 fw-bold">Poster Image URL (Optional)</label>
                            <input type="url" name="poster_url" class="form-control bg-white bg-opacity-10 border-0 text-white shadow-none" placeholder="https://example.com/image.jpg">
                        </div>
                    </div>
                    <div class="p-4 pt-0">
                        <button type="submit" class="btn btn-premium w-100 py-2 fs-6 rounded-pill">Add to List</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
