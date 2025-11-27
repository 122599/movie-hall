import MovieSearch from './components/MovieSearch';

function MovieListPage() {
    const handleMovieSelect = (movie) => {
        alert(`You selected: ${movie.title}`);
        // Or redirect: window.location.href = `/movies/${movie.id}`;
    };

    return (
        <div className="min-h-screen bg-gray-50 py-12">
            <div className="max-w-7xl mx-auto px-4">
                <h1 className="text-4xl font-bold text-center mb-10">Search Movies</h1>
                <MovieSearch onSelectMovie={handleMovieSelect} />
            </div>
        </div>
    );
}

export default MovieListPage;