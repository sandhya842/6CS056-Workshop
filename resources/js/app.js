import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Student Search
document.addEventListener('DOMContentLoaded', function () {

    const studentSearchInput = document.querySelector('#student-search');
    const studentsResults = document.querySelector('#students-results');

    if (!studentSearchInput || !studentsResults) {
        console.log('Student search elements not found.');
        return;
    }

    let studentSearchTimeout = null;
    let studentController = null;

    console.log('Student search JavaScript loaded successfully.');

    async function loadStudents(page = 1) {

        // Abort previous request
        if (studentController) {
            studentController.abort();
        }

        // Create new controller
        studentController = new AbortController();

        const baseUrl = studentsResults.dataset.url;
        const search = studentSearchInput.value.trim();

        const url = new URL(baseUrl, window.location.origin);

        url.searchParams.set('page', page);
        url.searchParams.set('search', search);

        console.log('Searching:', search);

        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                signal: studentController.signal
            });

            if (!response.ok) {
                throw new Error(`HTTP error: ${response.status}`);
            }

            const html = await response.text();

            studentsResults.innerHTML = html;

            console.log('Students loaded successfully.');

        } catch (error) {

            if (error.name === 'AbortError') {
                console.log('Previous request cancelled.');
                return;
            }

            console.error('Error loading students:', error);
        }
    }

    // Debounced Search
    studentSearchInput.addEventListener('input', function () {

        clearTimeout(studentSearchTimeout);

        studentSearchTimeout = setTimeout(function () {

            // Always start searching from page 1
            loadStudents(1);

        }, 300);

    });

    // Handle pagination
    studentsResults.addEventListener('click', function (event) {

        const link = event.target.closest('#student-pagination a');

        if (!link) {
            return;
        }

        event.preventDefault();

        const url = new URL(link.href);

        const page = url.searchParams.get('page') || 1;

        loadStudents(page);
    });

});