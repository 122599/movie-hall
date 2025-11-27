import { useState, useEffect } from 'react';
import axios from 'axios';

export default function MovieSearch({ onSelectMovie }) {
    const [query, setQuery] = useState('');
    const [results, setResults] = useState([]);
    const [loading, setLoading] = useState(false);
    const [showDropdown, setShowDropdown] = useState(false);

    useEffect(() => {
        if (query.length < 2) {
            setResults([]);
            setShowDropdown(false);
            return;
        }

        const timeoutId = setTimeout(() => {
            setLoading(true);
            axios.get(`/api/movies/search?q=${encodeURIComponent(query)}`)
                .then(response => {
                    setResults(response.data);
                    setShowDropdown(true);
                })
                .catch(() => {
                    setResults([]);
                })
                .finally(() => setLoading(false));
        }, 300);

        return () => clearTimeout(timeoutId);
    }, [query]);

    return (
        <div className="relative max-w-xl mx-auto mt-8">
            <div className="relative">
                <input
                    type="text"
                    value={query}
                    onChange={(e) => setQuery(e.target.value)}
                    placeholder="Search for movies by title, genre..."
                    className="w-full px-5 py-4 pr-12 text-lg border-2 border-gray-300 rounded-xl focus:outline-none focus:border-indigo-500 transition"
                />
                <svg className="absolute right-4 top-5 w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            {showDropdown && (
                <div className="absolute z-10 w-full mt-2 bg-white rounded-lg shadow-xl border border-gray-200 max-h-96 overflow-y-auto">
                    {loading && (
                        <div className="p-4 text-center text-gray-500">Searching...</div>
                    )}
                    {!loading && results.length === 0 && (
                        <div className="p-4 text-center text-gray-500">No movies found</div>
                    )}
                    {!loading && results.map(movie => (
                        <div
                            key={movie.id}
                            onClick={() => {
                                onSelectMovie?.(movie);
                                setQuery(movie.title);
                                setShowDropdown(false);
                            }}
                            className="p-4 hover:bg-indigo-50 cursor-pointer border-b border-gray-100 flex items-center gap-4"
                        >
                            {movie.poster && (
                                <img src={`/storage/${movie.poster}`} alt={movie.title} className="w-12 h-16 object-cover rounded" />
                            )}
                            <div>
                                <h3 className="font-semibold text-gray-800">{movie.title}</h3>
                                <p className="text-sm text-gray-600">{movie.genre} • {movie.duration} mins</p>
                            </div>
                        </div>
                    ))}
                </div>
            )}
        </div>
    );
}