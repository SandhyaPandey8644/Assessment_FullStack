document.addEventListener('DOMContentLoaded', function() {
    const searchBox = document.getElementById('search-box');
    const resultsContainer = document.getElementById('autocomplete-results');

    if (searchBox) {
        searchBox.addEventListener('keyup', function() {
            const query = this.value;

            if (query.length > 1) {
                fetch('ajax_search.php?q=' + encodeURIComponent(query))
                    .then(response => response.json())
                    .then(data => {
                        resultsContainer.innerHTML = '';
                        if (data.length > 0) {
                            resultsContainer.style.display = 'block';
                            data.forEach(movie => {
                                const div = document.createElement('div');
                                div.style.padding = '10px';
                                div.style.cursor = 'pointer';
                                div.style.borderBottom = '1px solid #eee';
                                div.innerHTML = `<strong>${movie.title}</strong> (${movie.release_year})`;
                                
                                div.addEventListener('mouseover', () => div.style.backgroundColor = '#f9f9f9');
                                div.addEventListener('mouseout', () => div.style.backgroundColor = '#fff');
                                
                                div.addEventListener('click', () => {
                                    window.location.href = 'movie_edit.php?id=' + movie.id;
                                });
                                
                                resultsContainer.appendChild(div);
                            });
                        } else {
                            resultsContainer.style.display = 'none';
                        }
                    })
                    .catch(err => console.error(err));
            } else {
                resultsContainer.style.display = 'none';
            }
        });

        // Hide when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target !== searchBox && e.target !== resultsContainer) {
                resultsContainer.style.display = 'none';
            }
        });
    }
});
